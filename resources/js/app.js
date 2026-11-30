import 'bootstrap/dist/css/bootstrap.min.css';
import 'bootstrap';
import 'jquery';

import $ from 'jquery';
import 'timepicker/jquery.timepicker.css';
import 'timepicker/jquery.timepicker.js';

$(document).ready(function () {
    $('.timepicker').timepicker({ 'scrollDefault': 'now',
        timeFormat: 'H:i',
        step: 30,
        minTime: '8:00',
        maxTime: '23:00'
    });
});


