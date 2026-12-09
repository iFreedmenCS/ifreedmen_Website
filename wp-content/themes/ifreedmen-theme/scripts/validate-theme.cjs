const fs = require('node:fs');
const path = require('node:path');
const { spawnSync } = require('node:child_process');
const root = path.resolve(__dirname, '..');
const required = ['index.php','style.css','functions.php','header.php','footer.php','sidebar.php','js/main.js'];
for (const file of required) {
  if (!fs.statSync(path.join(root,file)).isFile()) throw new Error('Missing file: '+file);
}
const css = fs.readFileSync(path.join(root,'style.css'),'utf8');
if (!/^Theme Name:\s*\S.+$/m.test(css)) throw new Error('Missing theme header');
for (const file of [...required.filter(f=>f.endsWith('.php')), '../../plugins/ifreedmen-git-sync.php']) {
  const check=spawnSync('php',['-l',path.join(root,file)],{stdio:'inherit'});
  if (check.error || check.status !== 0) throw new Error('PHP lint failed: '+file);
}
const js=spawnSync(process.execPath,['--check',path.join(root,'js/main.js')],{stdio:'inherit'});
if (js.error || js.status !== 0) throw new Error('JS syntax check failed');
console.log('PASS: required theme files and syntax. WordPress runtime not validated.');
