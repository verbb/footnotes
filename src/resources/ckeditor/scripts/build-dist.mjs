import { readFile, readdir, writeFile } from 'node:fs/promises';
import path from 'node:path';
import { build } from '@ckeditor/ckeditor5-dev-build-tools';

const input = 'src/index.js';

await build({
    input,
    output: 'dist/index.js',
    clean: true,
    sourceMap: true,
    external: ['ckeditor5'],
});

await build({
    input,
    output: 'dist/browser/index.js',
    clean: true,
    sourceMap: true,
    browser: true,
    name: 'footnotes',
    external: ['ckeditor5'],
});

// CKEditor includes the build machine's absolute theme path in its virtual CSS entry.
for (const directory of ['dist', 'dist/browser']) {
    for (const name of await readdir(directory)) {
        if (!name.endsWith('.css.map')) continue;

        const file = path.join(directory, name);
        const map = JSON.parse(await readFile(file, 'utf8'));
        const index = map.sources.findIndex(source => path.posix.basename(source) === '__cke5_bundle_css__.css');
        if (index === -1) continue;

        const theme = path.relative(directory, 'theme/index-content.css').split(path.sep).join('/');
        map.sources[index] = '__cke5_bundle_css__.css';
        map.sourcesContent[index] = `@import "${theme}";`;
        await writeFile(file, JSON.stringify(map));
    }
}
