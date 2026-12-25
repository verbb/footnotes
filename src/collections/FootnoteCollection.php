<?php
namespace verbb\footnotes\collections;

use verbb\footnotes\models\Footnote;
use verbb\footnotes\models\FootnoteReference;
use verbb\footnotes\models\Settings;
use verbb\footnotes\services\Documents;

use Craft;
use craft\helpers\Html;

use ArrayIterator;
use Countable;
use IteratorAggregate;
use Traversable;
use Twig\Markup;

class FootnoteCollection implements Countable, IteratorAggregate
{
    // Properties
    // =========================================================================

    private Documents $documents;
    private array $options;
    private array $items = [];
    private array $itemIndexes = [];
    private array $usedAnchorIds = [];
    private int $instance = 0;
    private string $referenceStyle;


    // Public Methods
    // =========================================================================

    public function __construct(Documents $documents, array $options = [])
    {
        $this->documents = $documents;
        $this->options = $options;
        $this->referenceStyle = Settings::normalizeReferenceStyle($options['referenceStyle'] ?? Settings::REFERENCE_STYLE_PLAIN);
    }

    public function add(mixed $value): Markup
    {
        $html = $this->documents->normalizeValue($value);

        if ($html === '') {
            return new Markup('', 'UTF-8');
        }

        $this->instance++;
        $fragment = $this->documents->split($html);
        $body = $this->_replaceReferences($fragment['body'], $fragment['definitions']);

        return new Markup($body, 'UTF-8');
    }

    public function render(array $options = []): Markup
    {
        if (!$this->items) {
            return new Markup('', 'UTF-8');
        }

        $listAttributes = $this->_mergeAttributes([
            'class' => ['footnotes-list'],
        ], $options['listAttributes'] ?? []);
        $itemAttributes = $options['itemAttributes'] ?? [];
        $backlinkAttributes = $options['backlinkAttributes'] ?? [];
        $items = '';

        foreach ($this->items as $footnote) {
            $backlinks = [];
            $references = $footnote->getReferences();
            $hasRepeatedReferences = count($references) > 1;

            foreach ($references as $key => $reference) {
                $label = $hasRepeatedReferences
                    ? Craft::t('footnotes', 'Back to footnote {number}, reference {reference}', [
                        'number' => $footnote->number,
                        'reference' => $key + 1,
                    ])
                    : Craft::t('footnotes', 'Back to footnote {number}', ['number' => $footnote->number]);
                $attributes = $this->_mergeCustomAttributes([
                    'class' => ['footnote-backlink'],
                    'data-footnote-backlink' => true,
                    'href' => '#' . $reference->anchorId,
                    'role' => 'doc-backlink',
                    'aria-label' => $label,
                ], $backlinkAttributes);
                $indicator = $hasRepeatedReferences ? $reference->label : '↑';
                $backlinks[] = Html::tag('a', $indicator, $attributes);
            }

            $backlinkContent = ($hasRepeatedReferences ? '↑ ' : '') . implode(' ', $backlinks);
            $backlinkGroup = Html::tag('div', $backlinkContent, [
                'class' => ['footnote-backlinks'],
                'data-footnote-backlinks' => true,
            ]);

            $attributes = $this->_mergeCustomAttributes([
                'class' => ['footnote-item'],
                'data-footnote-id' => $footnote->id,
                'id' => $footnote->anchorId,
            ], $itemAttributes);
            $items .= Html::tag('li', $backlinkGroup . (string)$footnote->html, $attributes);
        }

        $list = Html::tag('ol', $items, $listAttributes);
        $section = Html::tag('section', $list, [
            'class' => ['footnotes'],
            'data-footnotes' => true,
            'role' => 'doc-endnotes',
            'aria-label' => Craft::t('footnotes', 'Footnotes'),
        ]);

        return new Markup($section, 'UTF-8');
    }

    public function getHasNotes(): bool
    {
        return !empty($this->items);
    }

    public function count(): int
    {
        return count($this->items);
    }

    public function getIterator(): Traversable
    {
        return new ArrayIterator($this->items);
    }


    // Private Methods
    // =========================================================================

    private function _replaceReferences(string $body, array $definitions): string
    {
        $references = $this->documents->findReferences($body);

        if (!$references) {
            return $body;
        }

        $output = '';
        $offset = 0;

        foreach ($references as $referenceIndex => $reference) {
            $output .= substr($body, $offset, $reference['start'] - $offset);

            $attributes = $reference['attributes'];
            $noteId = trim((string)($attributes['data-footnote-id'] ?? ''));
            $referenceId = trim((string)($attributes['data-footnote-reference-id'] ?? ''));

            if ($noteId === '') {
                $noteId = 'legacy-' . $this->instance . '-' . ($referenceIndex + 1);
            }

            if ($referenceId === '') {
                $referenceId = $noteId . '-' . ($referenceIndex + 1);
            }

            $itemKey = $this->instance . ':' . $noteId;
            // The reference's copied text is plain text, so it's only ever output encoded.
            $definition = $definitions[$noteId] ?? [
                'html' => Html::encode((string)($attributes['data-footnote-text'] ?? '')),
                'text' => (string)($attributes['data-footnote-text'] ?? ''),
            ];
            $footnote = $this->_footnote($itemKey, $noteId, $definition);
            $referenceAnchorId = $this->_uniqueAnchorId($this->_anchorId('fnref', $referenceId));
            $referenceModel = new FootnoteReference(
                $referenceId,
                $referenceAnchorId,
                $footnote->anchorId,
                $this->_referenceLabel(count($footnote->getReferences()) + 1),
            );
            $footnote->addReference($referenceModel);

            $superscriptAttributes = $this->_mergeAttributes($attributes, [
                'class' => ['footnote', 'footnote-reference'],
                'data-footnote-reference' => true,
                'data-footnote-id' => $noteId,
                'data-footnote-reference-id' => $referenceId,
                'data-footnote-reference-style' => $this->referenceStyle,
            ]);
            unset($superscriptAttributes['id'], $superscriptAttributes['title']);

            $anchorAttributes = $this->_mergeCustomAttributes([
                'id' => $referenceAnchorId,
                'href' => '#' . $footnote->anchorId,
                'role' => 'doc-noteref',
                'aria-label' => Craft::t('footnotes', 'Footnote {number}', ['number' => $footnote->number]),
            ], $this->options['referenceAttributes'] ?? []);
            $anchor = Html::tag('a', $this->_referenceMarker($footnote->number), $anchorAttributes);
            $output .= Html::tag('sup', $anchor, $superscriptAttributes);
            $offset = $reference['start'] + $reference['length'];
        }

        return $output . substr($body, $offset);
    }

    private function _footnote(string $itemKey, string $noteId, array $definition): Footnote
    {
        if (isset($this->itemIndexes[$itemKey])) {
            return $this->items[$this->itemIndexes[$itemKey]];
        }

        $number = count($this->items) + 1;
        $anchorId = $this->_uniqueAnchorId($this->_anchorId('fn', $noteId));
        $footnote = new Footnote(
            $noteId,
            $number,
            (string)($definition['html'] ?? ''),
            (string)($definition['text'] ?? ''),
            $anchorId,
        );
        $this->itemIndexes[$itemKey] = count($this->items);
        $this->items[] = $footnote;

        return $footnote;
    }

    private function _anchorId(string $prefix, string $id): string
    {
        $scope = trim((string)($this->options['scope'] ?? ''));
        $token = $this->_publicAnchorToken($id);
        $value = $scope !== '' ? $scope . '-' . $token : $token;
        $value = preg_replace('/[^a-zA-Z0-9_.:-]+/', '-', $value) ?? '';

        return $prefix . '-' . trim($value, '-');
    }

    private function _publicAnchorToken(string $id): string
    {
        // Preserve the full UUID as stored identity while keeping public fragment URLs readable.
        if (preg_match('/^[0-9a-f]{8}-[0-9a-f]{4}-[1-5][0-9a-f]{3}-[89ab][0-9a-f]{3}-[0-9a-f]{12}$/i', $id) === 1) {
            return strtolower(substr(str_replace('-', '', $id), -10));
        }

        return $id;
    }

    private function _uniqueAnchorId(string $anchorId): string
    {
        $candidate = $anchorId;
        $suffix = 2;

        while (isset($this->usedAnchorIds[$candidate])) {
            $candidate = $anchorId . '-' . $suffix++;
        }

        $this->usedAnchorIds[$candidate] = true;

        return $candidate;
    }

    private function _referenceLabel(int $number): string
    {
        $label = '';

        while ($number > 0) {
            $number--;
            $label = chr(97 + ($number % 26)) . $label;
            $number = intdiv($number, 26);
        }

        return $label;
    }

    private function _referenceMarker(int $number): string
    {
        return $this->referenceStyle === Settings::REFERENCE_STYLE_BRACKETS ? '[' . $number . ']' : (string)$number;
    }

    private function _mergeCustomAttributes(array $base, mixed $custom): array
    {
        if (is_array($custom)) {
            // References and definitions find each other through these, so a custom value would break the links between them
            $custom = array_filter($custom, function($name) use ($base) {
                return !isset($base[$name]) || (!in_array($name, ['id', 'href'], true) && !str_starts_with((string)$name, 'data-footnote-'));
            }, ARRAY_FILTER_USE_KEY);
        }

        return $this->_mergeAttributes($base, $custom);
    }

    private function _mergeAttributes(array $base, mixed $custom): array
    {
        if (!is_array($custom)) {
            return $base;
        }

        foreach ($custom as $name => $value) {
            if ($name === 'class') {
                $base['class'] = array_values(array_unique(array_filter(array_merge(
                    preg_split('/\s+/', trim(implode(' ', (array)($base['class'] ?? [])))) ?: [],
                    preg_split('/\s+/', trim(implode(' ', (array)$value))) ?: [],
                ))));
            } else {
                $base[$name] = $value;
            }
        }

        return $base;
    }
}
