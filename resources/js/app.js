import './bootstrap';

import Alpine from 'alpinejs';
import quiz from './quiz';
import worksheetBuilder from './worksheet';

window.Alpine = Alpine;

Alpine.data('quiz', quiz);
Alpine.data('worksheetBuilder', worksheetBuilder);

Alpine.start();
