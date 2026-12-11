/*import 'bootstrap/dist/js/bootstrap.bundle.min.js';
import 'bootstrap/dist/css/bootstrap.min.css';*/
//import 'bootstrap';

import * as bootstrap from 'bootstrap';
import { createIcons, VectorPolygon, Spotlight  } from 'lucide';
import $ from 'jquery';

window.bootstrap = bootstrap;

createIcons({
    icons: { VectorPolygon, Spotlight }
});

window.$ = $;
window.jQuery = $;


// custom JS
import './schedule.js';