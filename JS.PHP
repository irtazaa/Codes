
<button type="button"
onclick="document.getElementById('demo').innerHTML = Date()"> // Add Date To <P>
Click me to display Date and Time.</button>
<p id="demo"></p>
________________________________________________________________________________

document.getElementById("demo").style.fontSize = "35px";

document.getElementById("demo").style.display = "none"; // Hide Element

document.getElementById("demo").style.display = "block"; // Show Element
__________________________________________________________________________________

<p id="demo">A Paragraph</p>

<button type="button" onclick="myFunction()">Try it</button> // Function Calling

<script>
function myFunction() {
  document.getElementById("demo").innerHTML = "Paragraph changed.";
}
</script>
____________________________________________________________________________________

Writing into an HTML element, using innerHTML or innerText.
Writing into the HTML output using document.write()
Writing into an alert box, using window.alert()
Writing into the browser console, using console.log()
window.print() method in the browser to print the content of the current window.
____________________________________________________________________________________
<script>
document.write(5 + 6);
</script>

<button type="button" onclick="document.write(5 + 6)">Try it</button>
____________________________________________________________________________________ 

<p id="demo"></p>

<script>
const person = {
  firstName: "John",
  lastName: "Doe",
  id: 5566,
  fullName: function() {
    return this.firstName + " " + this.lastName;
  }
};

document.getElementById("demo").innerHTML = person.fullName();
</script>
____________________________________________________________________________________

delete person.age;
____________________________________________________________________________________

myObj.myCars.car2;
____________________________________________________________________________________

