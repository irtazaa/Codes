JQUERY 

<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>

<script src="my_jquery_functions.js"></script>


//jQuery Syntax

//Basic syntax is: $(selector).action()

$(this).hide(); // Hides the current HTML element (usually used inside an event handler)

$("p").hide(); // Hides all <p> elements on the page

$(".test").hide(); // Hides all elements with class "test"

$("#test").hide(); // Hides the element with id "test"


$(document).ready(function(){

    // jQuery methods go here...
  
});


$("*");                  // Select all HTML elements
$(this);                 // Select the current HTML element (context-sensitive)
$("p.intro");            // Select all <p> elements with class "intro"
$("p:first");            // Select the first <p> element on the page
$("ul li:first");        // Select the first <li> element inside the first <ul>
$("ul li:first-child");  // Select the first <li> element of *every* <ul>
$("[href]");             // Select all elements that have an "href" attribute
$("a[target='_blank']"); // Select all <a> elements where target is "_blank"
$("a[target!='_blank']");// Select all <a> elements where target is NOT "_blank"
$(":button");            // Select all <button> elements and <input type="button">
$("tr:even");            // Select all even-numbered <tr> elements (index starts at 0)
$("tr:odd");             // Select all odd-numbered <tr> elements (index starts at 0)


click	    //Fired when the user clicks on an element (left mouse button). Often used to trigger actions like opening modals, submitting forms, toggling classes, etc.
dblclick	//Triggered when the element is double-clicked. Can be used for editing text inline, opening detailed views, etc.
mouseenter	//Fires when the mouse pointer enters the element. Unlike mouseover, it does not bubble and is often used for tooltip or hover effects.
mouseleave	//Fires when the mouse pointer leaves the element. Useful to hide tooltips or end hover animations.


// Keyboard Events
keypress    //Triggered when a key is pressed and that key produces a character. Deprecated in many browsers. Use keydown or keyup instead. Previously used to capture input characters.
keydown	    //Fires when any key is pressed down. Often used for shortcut keys, navigation with arrow keys, or catching control keys like Enter or Esc.
keyup       //Fires when a key is released. Commonly used to validate input as the user types, or to trigger live search or autocomplete

// Form Events
load	//Triggered when the page or an image is fully loaded. Used to start animations, hide preloaders, or initialize scripts that depend on the DOM or images being fully rendered. (Note: deprecated for most elements in jQuery)
resize	//Fires when the window is resized. Useful for responsive behavior like recalculating layout dimensions or showing/hiding elements based on viewport size.
scroll	//Triggered when the page or element is scrolled. Commonly used for infinite scrolling, sticky headers, scroll-based animations, or lazy loading content.

// Document/Window Events
submit	//Triggered when a form is submitted. Used to validate data or stop submission with event.preventDefault() for custom form handling.
change	//Fired when the value of an input, select, or textarea changes and loses focus. Used to react to field value changes like updating a preview or storing input data.
focus	//Triggered when an element (like an input) gains focus. Often used to highlight input fields or show additional help messages.
blur	//Triggered when an element loses focus. Commonly used to hide help text or validate a field when the user moves away from it.


$("input").focus(function(){
    $(this).css("background-color", "#cccccc");
});

$("p").on("click", function(){
    $(this).hide();
});

$("p").click(function(){
    $(this).hide();
});


$("p").hide(500); // more no means slow speed 

$("p").toggle(); // To Hide & Show Element

//  Get Content - text(), html(), and val()

text()      //Sets or returns the text content of selected elements
html()      //Sets or returns the content of selected elements (including HTML markup)
val()       //Sets or returns the value of form fields

// GET VALUE
$("#btn1").click(function(){
    alert("Text: " + $("#test").text());
});
 
$("#btn2").click(function(){
alert("HTML: " + $("#test").html());
});

$("button").click(function(){
    alert("Value: " + $("#test").val());
});

alert($("#w3s").attr("href"));


// SET VALUE
$("#btn1").click(function(){
    $("#test1").text("Hello world!");
});

$("#btn2").click(function(){
    $("#test2").html("<b>Hello world!</b>");
});

$("#btn3").click(function(){
    $("#test3").val("Dolly Duck");
});

$("#w3s").attr("href", "https://www.w3schools.com/jquery/");

//Remove Elements/Content

remove()    //Removes the selected element (and its child elements)
empty()     //Removes the child elements from the selected element

$("p").remove(".test, .demo");


$(document).ready(function(){ //Filter To Search In Table
  $("#myInput").on("keyup", function() {
    var value = $(this).val().toLowerCase();
    $("#myTable tr").filter(function() {
      $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1)
    });
  });
});



$.noConflict();
jQuery(document).ready(function(){
  jQuery("button").click(function(){
    jQuery("p").text("jQuery is still working!");
  });
});

$("button").click(function(){
  $("p").hide("slow", function(){
    alert("The paragraph is now hidden");
  });
});

$("#p1").css("color", "red").slideUp(2000).slideDown(2000);












