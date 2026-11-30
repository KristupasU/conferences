import 'bootstrap/dist/css/bootstrap.min.css';
import 'bootstrap';
import 'jquery';

import flatpickr from "flatpickr";
import "flatpickr/dist/flatpickr.css";

import $ from 'jquery';
import 'timepicker/jquery.timepicker.css';
import 'timepicker/jquery.timepicker.js';

flatpickr(".datepicker", {
    dateFormat: "Y-m-d",
    enableTime: false
});

$(document).ready(function () {
    $('.timepicker').timepicker({ 'scrollDefault': 'now',
        timeFormat: 'H:i',
        step: 30,
        minTime: '8:00',
        maxTime: '23:00'
    });
});
