// All application behaviour (select2, daterangepicker, sidebar toggle, AJAX
// forms, etc.) lives in public/assets/libs/custom/js/custom.js, loaded
// separately in layouts/master.blade.php. This file used to contain a
// duplicate, stale copy of that same code, which caused jQuery click
// handlers (like the sidebar toggle) to be bound twice and cancel each
// other out.
//
// Intentionally left with no imports: the old "./bootstrap" (lodash/axios
// via require()) only worked under the project's old Laravel Mix setup -
// Vite doesn't polyfill require() the same way, so importing it here
// crashed every page with "require is not defined". Nothing in the app
// currently relies on window.axios/window._, so this file does nothing
// on purpose. Do not re-add app logic or the bootstrap import here.
