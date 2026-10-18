const fs = require("node:fs");
const path = require("node:path");
const archiver = require("archiver");
const ignore = require("ignore");

const themeRoot = path.resolve(__dirname, "..");
const archivePath = path.join(themeRoot, "mokshya.zip");
const ignoreRules = ignore().add(
  fs.readFileSync(path.join(themeRoot, ".distignore"), "utf8"),
);

async function collectFiles(directory = themeRoot, files = []) {
  const entries = await fs.promises.readdir(directory, { withFileTypes: true });

  for (const entry of entries) {
    const absolutePath = path.join(directory, entry.name);
    const relativePath = path.relative(themeRoot, absolutePath).split(path.sep).join("/");

    if (ignoreRules.ignores(relativePath) || ignoreRules.ignores(`${relativePath}/`)) {
      continue;
    }

    if (entry.isDirectory()) {
      await collectFiles(absolutePath, files);
    } else if (entry.isFile()) {
      files.push({ absolutePath, relativePath });
    }
  }

  return files;
}

async function createArchive() {
  const files = await collectFiles();
  const output = fs.createWriteStream(archivePath);
  const archive = archiver("zip", { zlib: { level: 9 } });

  return new Promise((resolve, reject) => {
    output.on("close", () => {
      console.log(`Created ${path.basename(archivePath)} (${archive.pointer()} bytes)`);
      resolve();
    });
    output.on("error", reject);
    archive.on("error", reject);
    archive.pipe(output);

    for (const file of files) {
      archive.file(file.absolutePath, { name: `mokshya/${file.relativePath}` });
    }

    archive.finalize().catch(reject);
  });
}

createArchive().catch((error) => {
  console.error("Failed to create the theme archive:", error);
  process.exitCode = 1;
});