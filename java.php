JAVA

System.out.println("Hello World!"); //output

Varibale are declare with datatypes

String txt = "Please locate where 'locate' occurs!";
System.out.println("The length of the txt string is: " + txt.length());
System.out.println(txt.toUpperCase());   // Outputs "HELLO WORLD"
System.out.println(txt.toLowerCase());   // Outputs "hello world"
System.out.println(txt.indexOf("locate")); // Outputs 7

String Concatenation
String firstName = "John";
String lastName = "Doe";
System.out.println(firstName + " " + lastName);

Math.max(5, 10);
Math.min(5, 10);

Math.abs(-4.7);
Math.sqrt(64);
Math.random();

\'	'	Single quote
\"	"	Double quote
\\	\	Backslash

\n	New Line	
\r	Carriage Return	
\t	Tab	
\b	Backspace	
\f	Form Feed

String[] cars = {"Volvo", "BMW", "Ford", "Mazda"};
for (String i : cars) {
  System.out.println(i);
}

String result = (time < 18) ? "Good day." : "Good evening."; // Ternary Operator

String name = scanner.nextLine(); // Read Input
int age = scanner.nextInt();
float height = scanner.nextFloat();


import java.util.Scanner;


class Main {
  public static void main(String[] args) {
    Scanner myObj = new Scanner(System.in);

    System.out.println("Enter name, age and salary:");

    // String input
    String name = myObj.nextLine();

    // Numerical input
    int age = myObj.nextInt();
    double salary = myObj.nextDouble();

    // Output input by user
    System.out.println("Name: " + name);
    System.out.println("Age: " + age);
    System.out.println("Salary: " + salary);
  }
}


// Create a Main class
public class Main {
  int x;  // Create a class attribute

  // Create a class constructor for the Main class
  public Main() {
    x = 5;  // Set the initial value for the class attribute x
  }

  public static void main(String[] args) {
    Main myObj = new Main(); // Create an object of class Main (This will call the constructor)
    System.out.println(myObj.x); // Print the value of x
  }
}














