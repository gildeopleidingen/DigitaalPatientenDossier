const fs = require('fs');
const path = require('path');

const projectRoot = path.resolve(__dirname, '..');
const targets = {
  'bootstrap-css': [
    {
      from: path.join(projectRoot, 'node_modules/bootstrap/dist/css/bootstrap.min.css'),
      to: path.join(projectRoot, 'assets/vendor/bootstrap/css/bootstrap.min.css'),
    },
    {
      from: path.join(projectRoot, 'node_modules/bootstrap/dist/css/bootstrap.min.css.map'),
      to: path.join(projectRoot, 'assets/vendor/bootstrap/css/bootstrap.min.css.map'),
    },
  ],
  'bootstrap-js': [
    {
      from: path.join(projectRoot, 'node_modules/bootstrap/dist/js/bootstrap.bundle.min.js'),
      to: path.join(projectRoot, 'assets/vendor/bootstrap/js/bootstrap.bundle.min.js'),
    },
    {
      from: path.join(projectRoot, 'node_modules/bootstrap/dist/js/bootstrap.bundle.min.js.map'),
      to: path.join(projectRoot, 'assets/vendor/bootstrap/js/bootstrap.bundle.min.js.map'),
    },
  ],
  jquery: [
    {
      from: path.join(projectRoot, 'node_modules/jquery/dist/jquery.min.js'),
      to: path.join(projectRoot, 'assets/vendor/jquery/jquery.min.js'),
    },
    {
      from: path.join(projectRoot, 'node_modules/jquery/dist/jquery.min.map'),
      to: path.join(projectRoot, 'assets/vendor/jquery/jquery.min.map'),
    },
  ],
};

const task = process.argv[2];
const files = targets[task];

if (!files) {
  console.error(`Unknown asset task: "${task}". Use one of: ${Object.keys(targets).join(', ')}`);
  process.exit(1);
}

for (const file of files) {
  fs.mkdirSync(path.dirname(file.to), { recursive: true });

  if (!fs.existsSync(file.from)) {
    throw new Error(`Missing source file: ${file.from}`);
  }

  fs.copyFileSync(file.from, file.to);
  console.log(`Copied ${path.relative(projectRoot, file.from)} -> ${path.relative(projectRoot, file.to)}`);
}
