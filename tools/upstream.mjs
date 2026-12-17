import { readFileSync, writeFileSync } from 'node:fs';
import { createHash } from 'node:crypto';

const lock = new URL('./upstream.json', import.meta.url);
const pin = JSON.parse(readFileSync(lock));
const major = pin.version.split('.')[0];
const allowed = version => /^\d+\.\d+\.\d+$/.test(version) && version.split('.')[0] === major;
const compare = (a, b) => a.localeCompare(b, 'en', {numeric: true});

if (process.argv[2] === '--latest') {
    const response = await fetch('https://registry.npmjs.org/ua-parser-js');
    if (!response.ok) throw Error(response.statusText);
    const versions = Object.keys((await response.json()).versions).filter(allowed);
    if (!versions.length) throw Error('No matching release');
    console.log(versions.sort(compare).at(-1));
}

export function sources(root) {
    const pkg = JSON.parse(readFileSync(root + '/package.json'));
    if (pkg.name !== 'ua-parser-js' || pkg.license !== pin.license || !allowed(pkg.version)) {
        throw Error('Unexpected upstream project, major version or license');
    }
    const result = {};
    const hashes = {};
    for (const [file, expected] of Object.entries(pin.files)) {
        const code = readFileSync(root + '/' + file, 'utf8').replaceAll('\r\n', '\n');
        const hash = createHash('sha256').update(code).digest('hex');
        if (hash !== expected && (process.argv[3] !== '--update' || compare(pkg.version, pin.version) <= 0)) {
            throw Error('Unexpected checksum for ' + file);
        }
        result[file] = code;
        hashes[file] = hash;
    }
    if (pkg.version !== pin.version) {
        if (process.argv[3] !== '--update' || compare(pkg.version, pin.version) <= 0) throw Error('Unexpected tag');
        writeFileSync(lock, JSON.stringify({...pin, version: pkg.version, files: hashes}, null, 4) + '\n');
    }
    return result;
}
