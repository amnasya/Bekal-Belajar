import './bootstrap';

import Alpine from 'alpinejs';
import quiz from './quiz';

window.Alpine = Alpine;

Alpine.data('quiz', quiz);

Alpine.start();
