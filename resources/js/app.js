import './bootstrap';
const $ = require( "jquery" );
const datatable = require('datatables');
const intlTelInput = require('intl-tel-input');
global.intl = intlTelInput;
$(document).ready(function() {
    console.log("Ready");
})
$('#testTable').dataTable();


