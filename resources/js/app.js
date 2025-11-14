import './bootstrap';

//zmiana kursora kiedy działa ajax
$(document).ajaxStart(function() {  
    $("html").css("cursor", "wait");  
}).ajaxStop(function() {
    $("html").css("cursor", "default");  
});