JAVA

/* Baisc Synatx */

public class Main { /* Baisc Synatx */
  public static void main(String[] args) {
    System.out.println("Hello World"); // Print with new line 
    System.out.print("Hello World"); // Print without new line 
  }
}

/* Varibale are declare with datatypes */

int myNum = 5;               // Integer (whole number)
float myFloatNum = 5.99f;    // Floating point number
char myLetter = 'D';         // Character
boolean myBool = true;       // Boolean
String myText = "Hello";     // String

/* Casting  */

//Convert userScore to float to make sure that the division is accurate 
float percentage = (float) userScore / maxScore * 100.0f;


/* Math */

Math.max(5, 10);
Math.min(5, 10);

Math.abs(-4.7);
Math.sqrt(64);
Math.random();

/* Strings */

String txt = "Hello World";
System.out.println(txt.toUpperCase());      // Outputs "HELLO WORLD"
System.out.println(txt.toLowerCase());     // Outputs "hello world"
System.out.println(txt.indexOf("World")); // 6
System.out.println(txt.length());        // 11

System.out.println(firstName + " " + lastName);// " " space b/w "" create space

\n	New Line	

/* Array */

String[] cars = {"Volvo", "BMW", "Ford", "Mazda"};

System.out.println(cars[0]);

for (String i : cars) {
  System.out.println(i);
}

/* Ternary Operator */

String result = (time < 18) ? "Good day." : "Good evening."; 

/* Read Input */

import java.util.Scanner;

class MyClass {
  public static void main(String[] args) {
    Scanner myObj = new Scanner(System.in);
    System.out.println("Enter username");

    String userName = myObj.nextLine();
    System.out.println("Username is: " + userName);
  }
}

/* Block Scope */

public class Main {
  public static void main(String[] args) {
    { 
      int x = 100;
      System.out.println(x);
    } 
  }
}

/* Classes */

public class Main {
 
  static void myStaticMethod() {
    System.out.println("Static methods can be called without creating objects");
  }

  public void myPublicMethod() {
    System.out.println("Public methods must be called by creating objects");
  }

  public static void main(String[] args) {

    myStaticMethod(); // Call the static method

    Main myObj = new Main(); // Create an object of Main
    myObj.myPublicMethod(); // Call the public method on the object
  }
} // Note static with variable produce same result  



/* Abstract method */

abstract class Animal {
    abstract void makeSound(); // abstract method

    void eat() {
        System.out.println("Eating...");
    }
}

class Dog extends Animal {
    void makeSound() {
        System.out.println("Bark");
    }
}

public class Main {
    public static void main(String[] args) {
        // Animal a = new Animal(); ❌ Not allowed
        Dog d = new Dog();       // ✅ OK
        d.makeSound();
        d.eat();
    }
}

/* Encapsulation */

public class Main {
  public static void main(String[] args) {
    Person myObj = new Person();
    myObj.setName("John"); // Set the value of the name variable to "John"
    System.out.println(myObj.getName());
  }
}

/* Inheritance */

class Vehicle {
  protected String brand = "Ford";      
  public void honk() {                   
    System.out.println("Tuut, tuut!");
  }
}

class Car extends Vehicle {
  private String modelName = "Mustang";  
  public static void main(String[] args) {

    Car myCar = new Car();
    myCar.honk();

    System.out.println(myCar.brand + " " + myCar.modelName);
  }
}

/* Encapsulation */

class Animal {
    void makeSound() {
        System.out.println("Animal makes a sound");
    }
}

class Dog extends Animal {
    void makeSound() {
        System.out.println("Dog barks");
    }
}

public class Main {
    public static void main(String[] args) {
        Animal a = new Dog();     // Polymorphic reference
        a.makeSound();            // Output: Dog barks (runtime decision)
    }
}

/* Interfaces */

// Interface
interface Animal {
  public void animalSound(); // interface method (does not have a body)
  public void sleep(); // interface method (does not have a body)
}

// Pig "implements" the Animal interface
class Pig implements Animal {
  public void animalSound() {
    // The body of animalSound() is provided here
    System.out.println("The pig says: wee wee");
  }
  public void sleep() {
    // The body of sleep() is provided here
    System.out.println("Zzz");
  }
}

class Main {
  public static void main(String[] args) {
    Pig myPig = new Pig();  // Create a Pig object
    myPig.animalSound();
    myPig.sleep();
  }
}


/* Enum */

enum Day {
    MONDAY, TUESDAY, WEDNESDAY, THURSDAY, FRIDAY, SATURDAY, SUNDAY
}

public class Main {
    public static void main(String[] args) {
        Day today = Day.MONDAY;

        // Use switch to check enum value
        switch (today) {
            case MONDAY:
                System.out.println("Start of the work week!");
                break;
            case FRIDAY:
                System.out.println("Almost weekend!");
                break;
            case SUNDAY:
                System.out.println("Rest day!");
                break;
            default:
                System.out.println("Just another day.");
        }
    }
}















