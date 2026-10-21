const gulp = require("gulp");
const sass = require("gulp-sass")(require("sass"));

function compileSass() {
  return gulp
    .src("./assets/scss/style.scss")
    .pipe(sass().on("error", sass.logError))
    .pipe(gulp.dest("./"));
}

function compileEditorSass() {
  return gulp
    .src("./assets/scss/editor-style.scss")
    .pipe(sass().on("error", sass.logError))
    .pipe(gulp.dest("./assets/css"));
}

function watchSass() {
  gulp.watch("./assets/scss/**/*.scss", compileSass);
}

gulp.task("sass", gulp.parallel(compileSass, compileEditorSass));
gulp.task("watch", watchSass);
