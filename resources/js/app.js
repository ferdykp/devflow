// Progressive enhancement: native forms still work without JavaScript.
// Each module wires one feature; they run in this order, the same order as the former single file.

/**
 * Echo exposes an expressive API for subscribing to channels and listening
 * for events that are broadcast by Laravel. Echo and event broadcasting
 * allow your team to quickly build robust real-time web applications.
 */
import './echo';
import './modules/theme';
import './modules/relative-time';
import './modules/github-activity';
import './modules/password';
import './modules/markdown-editor';
import './modules/create-dialog';
import './modules/confirm-dialog';
import './modules/pwa';
import './modules/web-push';
import './modules/navigation-progress';
import './modules/command-palette';
import './modules/note-autosave';
import './modules/sidebar';
import './modules/toast';
import './modules/async-forms';
import './modules/task-board';
import './modules/focus-sortable';
import './modules/weekly-review';
import './modules/work-schedule';
import './modules/calendar';
import './modules/menus';
import './modules/form-guards';
import './modules/context-builder';
import './modules/clipboard';
