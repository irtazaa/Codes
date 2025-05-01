C#


Header files:

C++ uses #include <iostream>
    using namespace std;

C# uses using System;

Main function syntax:

C++ uses int main()

C# uses static void Main(string[] args)

Input method:

C++ uses cin >> variable;

C# uses int age = int.Parse(Console.ReadLine());

Output method:

C++ uses cout << "text";

C# uses Console.WriteLine("text");


namespace Variables
{
    class Program
    {
        static void Main(string[] args)
        {

            string characterName = "George";
            int characterAge = 70;
            Double x = 44.2;
            bool b = true;
            char grade = 'A' ;

            Console.WriteLine("There once was a man named " + characterName);
            Console.WriteLine("He was " + characterAge + " years old");
            Console.WriteLine("He really liked the name " + characterName);
            Console.WriteLine(x);
            Console.WriteLine(b);
            Console.WriteLine(grade);
        


            string name = "Mike";    // String's are objects not primitives
            char testGrade = 'A';    // single 16-bit Unicode character.

            // short, int, long can be pre-pended with 'u' for 'unsigned'
            byte age0 = 0;           // 8-bit unsigned integer
            short age1 = 10;         // 16-bit signed integer.
            int age2 = 20;           // 32-bit signed integer
            long age3 = 30L;         // 64-bit signed integer

            float gpa0 = 2.5F;       // 32-bit floating point
            double gpa1 = 3.5;       // 64-bit double-precision floating point
            decimal gpa2 = 4.5M;     // 128-bit precise decimal
            

            bool isTall;             // 1 bit -> true/false
            isTall = true;

            name = "John";

            Console.WriteLine("Your name is " + name);
            Console.WriteLine($"Your name is {name}");  // Second Method
            Console.ReadLine();

        }
    }
}

namespace Strings
{
    class Program
    {
        static void Main(string[] args)
        {

            string greeting = "Hello";
        
            Console.WriteLine(greeting.Length);
            Console.WriteLine(greeting[0]);
            Console.WriteLine(greeting.IndexOf("llo"));
            Console.WriteLine(greeting.IndexOf("z"));
            Console.WriteLine(greeting.Substring(2));
            Console.WriteLine(greeting.Substring(1));
            Console.ReadLine();

        }
    }
}

namespace Numbers
{
    class Program
    {
        static void Main(string[] args)
        {

            Console.WriteLine(2 * 3);      // Basic Arithmetic: +, -, /, *
            Console.WriteLine(10 % 3);      // Modulus Op. : returns remainder of 10/3
            Console.WriteLine(1 + 2 * 3);   // order of operations
            Console.WriteLine(10 / 3.0);      // int's and doubles


            int num = 10;
            num += 100; // +=, -=, /=, *=
            Console.WriteLine(num);

            num++;
            Console.WriteLine(num);

            Console.WriteLine(Math.Pow(2, 3));
            Console.WriteLine(Math.Sqrt(144));
            Console.WriteLine(Math.Round(2.7));
            Console.ReadKey();

        }
    }
}

namespace Gettinginputformuser
{
    class Program
    {
        static void Main(string[] args)
        {

            Console.Write("Enter username: ");
            string username = Console.ReadLine();
            Console.WriteLine($"Hello {username}");
            Console.ReadLine();

        }
    }
}

namespace Array
{
    class Program
    {
        static void Main(string[] args)
        {

            //int [] luckyNumbers = new int[10];
            int[] luckyNumbers = { 4, 8, 15, 16, 23, 42 };
            //         indexes:    0  1  2   3   4   5

            luckyNumbers[0] = 90;
            Console.WriteLine(luckyNumbers[0]);
            Console.WriteLine(luckyNumbers[1]);
            Console.WriteLine(luckyNumbers.Length);
            Console.ReadLine();

        }
    }
}

namespace Functions_Methods
{
    class Program
    {
        static void Main(string[] args)
        {
            Console.WriteLine("Enter first integer");
            int a =Convert.ToInt16( Console.ReadLine() );
            Console.WriteLine("Enter Second integer");
            int b = Convert.ToInt16(Console.ReadLine());
            int sum = AddNumbers (a , b);
            Console.WriteLine( sum +"is the sum of entered numbers");
            Console.ReadLine();
        }

        public static int AddNumbers(int num1, int num2)
        {
            return num1 + num2;
        }

    }
}

namespace Return
{
   
   class TemperatureConverter
        {
            static double ConvertFahrenheitToCelsius(double temperatureF)
            {
                double temperatureC = (temperatureF - 32) * 5 / 9;
                return temperatureC;
            }
            static void Main()
            {
                Console.Write(
                "Enter your body temperature in Fahrenheit degrees: ");
                double temperature = double.Parse(Console.ReadLine());
                temperature = ConvertFahrenheitToCelsius(temperature);
                Console.WriteLine(
                "Your body temperature in Celsius degrees is {0}.",
                temperature);
                if (temperature >= 37)
                {
                    Console.WriteLine("You are ill!");
                }

                    Console.ReadKey();
            }

   }
}

namespace Switch
{
    class Program
    {
        static void Main(string[] args)
        {
            Console.WriteLine("Do you enjoy C# ? (yes/no/maybe)");
            string input = Console.ReadLine();
            switch (input.ToLower())
            {
                case "yes":
                case "maybe":
                    Console.WriteLine("Great!");
                    Console.ReadLine();
                    break;
                case "no":
                    Console.WriteLine("Too bad!");
                    Console.ReadLine();
                    break;
                default:
                    Console.WriteLine("I'm sorry, I don't understand that!");
                    Console.ReadLine();
                    break;
            }
        }
    }
}

namespace While
{
    class Program
    {
        static void Main(string[] args)
        {

            int index = 1;
            while (index <= 5)
            {
                Console.WriteLine(index);
                index++;
            }
            Console.ReadLine();
        }
    }
}

namespace Do_while
{
    class Program
    {
        static void Main(string[] args)
        {
           int  index = 1;
            do
            {
                Console.WriteLine(index);
                index++;
            } while (index <= 5);
            Console.ReadLine();
        }
    }
}

namespace For_each_loop
{
    class Program
    {
        static void Main(string[] args)
        {
            int[] numbers = { 2, 3, 5, 7, 11, 13, 17, 19 };
            foreach (int i in numbers)
            {
                Console.Write(" " + i);
            }
            Console.WriteLine();
            string[] towns = { "London", "Paris", "Milan", "New York" };
            foreach (string town in towns)
            {
                Console.Write(" " + town);
            }
            Console.ReadLine();

        }
    }
}

namespace For_loop
{
    class Program
    {
        static void Main(string[] args)
        {
            for (int i = 0; i < 10; i++)
            {
                Console.WriteLine("Value of i: {0}", i);
            }
            Console.ReadLine();
        }
    }
}

namespace Exponent_Function
{
    class Program
    {
        static void Main(string[] args)
        {
            Console.WriteLine(GetPow(5,6));
            Console.ReadKey();
        }


        static int GetPow(int baseNum, int powNum)
        {
            int result = 1;
            for (int i = 0; i < powNum; i++)
            {
                result = result * baseNum;
            }
            return result;
        }

    }
}

namespace _2D_Array
{
    class Program
    {
        static void Main(string[] args)
        {

            // int [][] numberGrid = new int[2][3];
            int[,] array = { { 1, 2 },
                             { 3, 5 },
                             { 9, 7 } }; 
                     
            Console.WriteLine(array[0,0]);
            Console.WriteLine(array[0,1]);
            Console.WriteLine(array[1,1]);

            Console.ReadLine();

        }
    }
}

namespace Comments
{
    class Program
    {
        static void Main(string[] args)
        {

            /*
            multi
            line
            comment
            */

            // single
            // line
            // comment
            Console.ReadKey();
        }
    }
}

namespace Try__Catch
{
    class Program
    {
        static void Main(string[] args)
        {
            try
            {
                int division = 10 / Convert.ToInt32(Console.ReadLine());
            }
          
            catch (Exception e)
            {
                Console.WriteLine(e);
                Console.ReadKey();
            }


            try
            {
                Product p2 = new Product();
                p2.Id = 1;
                p2.Name = "Laptop";
                p2.Quantity = -10;
                Console.WriteLine(p2.Quantity);
            }
            catch (InvalidStockException ex)
            {

                Console.WriteLine(ex.Message);
            }



            Console.ReadLine();

        }
    }
}

namespace Class
{
      
    
        class Box
        {
            public double length;   // Length of a box
            public double breadth;  // Breadth of a box
            public double height;   // Height of a box
        }
        class Boxtester
        {
            static void Main(string[] args)
            {
                Box Box1 = new Box();   // Declare Box1 of type Box
                Box Box2 = new Box();   // Declare Box2 of type Box
                double volume = 0.0;    // Store the volume of a box here

                // box 1 specification
                Box1.height = 5.0;
                Box1.length = 6.0;
                Box1.breadth = 7.0;

                // box 2 specification
                Box2.height = 10.0;
                Box2.length = 12.0;
                Box2.breadth = 13.0;

                // volume of box 1
                volume = Box1.height * Box1.length * Box1.breadth;
                Console.WriteLine("Volume of Box1 : {0}", volume);

                // volume of box 2
                volume = Box2.height * Box2.length * Box2.breadth;
                Console.WriteLine("Volume of Box2 : {0}", volume);
                Console.ReadKey();
            }
        }
    
}

namespace Constructor
{
    class Program
    {

        public class Book
        {
            public String title;
            public String author;

            public Book(String title, String author)
            {
                this.title = title;
                this.author = author;
            }
        

       
            public static void Main(string[] args)
            {
                Book book1 = new Book("Harry Potter", "JK Rowling");
                Console.WriteLine(book1.title);

                Book book2 = new Book("Lord of the Rings", "JRR Tolkien");
                Console.WriteLine(book2.title);
                Console.ReadLine();
            }
        }

    }
}

namespace Getter_Setters
{
    class Program
    {
        static void Main(string[] args)
        {
        }
    }


    public class Movie
    {
        private String title;
        private String rating;

        public Movie(String title, String rating)
        {
            this.title = title;
            this.setRating(rating);
        }

        public String getRating()
        {
            return this.rating;
        }
        public void setRating(String rating)
        {
            if (rating == "G" || rating == "PG" || rating == "PG-13" || rating == "R" || rating == "NR")
            {
                this.rating = rating;
            }
            else
            {
                this.rating = "NR";
            }
        }
    }
}

namespace Inheritance
{

    class Shape
    {
        public void setWidth(int w)
        {
            width = w;
        }
        public void setHeight(int h)
        {
            height = h;
        }
        protected int width;
        protected int height;
    }

    // Derived class
    class Rectangle : Shape
    {
        public int getArea()
        {
            return (width * height);
        }
    }
    class RectangleTester
     {
        static void Main(string[] args)
        {
            Rectangle Rect = new Rectangle();

            Rect.setWidth(5);
            Rect.setHeight(7);

            // Print the area of the object.
            Console.WriteLine("Total area: {0}", Rect.getArea());
            Console.ReadKey();
        }
     }  

}


































































namespace Float
{
    class Program
    {
        static void Main(string[] args)
        {
            float floatPI = 3.14f;
            Console.WriteLine(floatPI); 
            double doublePI = 3.14;
            Console.WriteLine(doublePI); 
            double nan = Double.NaN;
            Console.WriteLine(nan); 
            double infinity = Double.PositiveInfinity;
            Console.WriteLine(infinity);
            double infinite = Double.NegativeInfinity;
            Console.WriteLine(infinite);
            Console.ReadKey();
        }
    }
}


namespace Integer
{
    class Program
    {
        static void Main(string[] args)
        {
            byte centuries = 20;
            ushort years = 2000;
            uint days = 730480;
            ulong hours = 17531520;
            
            Console.WriteLine(centuries + " centuries are " + years +
            " years, or " + days + " days, or " + hours + " hours.");

            Console.ReadKey();


        }
    }
}


namespace Character_literals
{
    class Program
    {
        static void Main(string[] args)
        {
            // An ordinary character
            char character = 'a';
            Console.WriteLine(character);
            // Unicode character code in a hexadecimal format
            character = '\u003A';
            Console.WriteLine(character);
            // Assigning the single quotiation character (escaped as \')
            character = '\'';
            Console.WriteLine(character);
            // Assigning the backslash character (escaped as \\)
            character = '\\';
            Console.WriteLine(character);
            Console.ReadKey();
        }
    }
}


namespace Bool_data_type
{
    class Program
    {
        static void Main(string[] args)
        {
            int a = 1;
            int b = 2;
            
            bool greaterAB = (a > b);
            bool equalA1 = (a == 1);
         
            if (greaterAB)
            {
                Console.WriteLine("A > B");
            }
            else
            {
                Console.WriteLine("A <= B");
            }
            Console.WriteLine("greaterAB = " + greaterAB);
            Console.WriteLine("equalA1 = " + equalA1);
            Console.ReadKey();
        }
    }
}

namespace Data_type_Capacity
{
    class Program
    {
        static void Main(string[] args)
        {
            Console.WriteLine("byte Min Value : " + byte.MinValue);
            Console.WriteLine("byte Max Value : " + byte.MaxValue);
            Console.WriteLine("Short Min Value " + short.MinValue);
            Console.WriteLine("Short Max Value : " + short.MaxValue);
            Console.WriteLine("Integer Min Value : " + int.MinValue);
            Console.WriteLine("Integer Max Value : " + int.MaxValue);
            Console.WriteLine("Long Min Value : " + long.MinValue);
            Console.WriteLine("Long Max Value : " + long.MaxValue);

            Console.ReadLine();
        }
    }
}

namespace Var_vs_Dynamic_keyword
{
    class Program
    {
        static void Main(string[] args)
        {

            var age = 19;
            Console.WriteLine(age.GetType());
            //age = "wrong"; 

            dynamic a = 10;
            Console.WriteLine(a.GetType());

            a = "ali";
            Console.WriteLine(a.GetType());

            Console.ReadKey();

        }
    }
}


namespace Casting_and_Converting
{
    class Program
    {
        static void Main(string[] args)
        {

            Console.WriteLine((int)3.14);
            Console.WriteLine((double)3);
            int intFromString = Convert.ToInt32("50");
            double doubleFromString = Convert.ToDouble("50.99");
            Console.WriteLine(100 + intFromString);
            Console.WriteLine(100 + doubleFromString);
            Console.ReadKey();

        }
    }
}

namespace Placeholder
{
    class Program
    {
        static void Main(string[] args)

        {
            string name = "Irtaza";
            int age = 18;
            string town = "Eazy";
            Console.Write( "{0} is {1} years old from {2}!\n ", name, age, town);

            Console.ReadKey();
        }
    }
}



namespace Comparison_Operators
{
    class Program
    {
        static void Main(string[] args)
        {
            int x = 10, y = 5;
            Console.WriteLine("x > y : " + (x > y)); 
            Console.WriteLine("x < y : " + (x < y)); 
            Console.WriteLine("x >= y : " + (x >= y)); 
            Console.WriteLine("x <= y : " + (x <= y)); 
            Console.WriteLine("x == y : " + (x == y)); 
            Console.WriteLine("x != y : " + (x != y));
            Console.ReadKey();
        }
    }
}



namespace Conversion_to_String
{
    class Program
    {
        static void Main(string[] args)
        {
            int a = 5;
            int b = 7;
            string sum = "Sum = " + (a + b);
            Console.WriteLine(sum);
            String incorrect = "Sum = " + a + b;
            Console.WriteLine(incorrect);
            Console.WriteLine(
            "Perimeter = " + 2 * (a + b) + ". Area = " + (a * b) + ".");
            Console.ReadKey();
        }
    }
}


namespace Implicit_Type_Conversion
{
    class Program
    {
        static void Main(string[] args)
        {
            int myInt = 5;
            Console.WriteLine(myInt); 
            long myLong = myInt;
            Console.WriteLine(myLong);
            Console.WriteLine(myLong + myInt);

            Console.ReadKey();

        }
    }
}


namespace Nullables
{
    class Program
    {
        static void Main(string[] args)
        {
            int i = 5;
            int? ni = i;
            Console.WriteLine(ni);

            Console.WriteLine(ni.HasValue);
            i = ni.Value;
            Console.WriteLine(i);
            ni = null;

            Console.WriteLine(ni.HasValue);
            i = ni.GetValueOrDefault();
            Console.WriteLine(i);

            Console.ReadLine();
        }
    }
}



namespace Time_and__Date
{
    class Program
    {
        static void Main(string[] args)
        {
            DateTime ow = DateTime.Now;
            Console.WriteLine(ow.ToString());
            Console.WriteLine(ow.AddDays(-3).ToString());
            Console.WriteLine(ow.ToShortTimeString());
            Console.WriteLine(ow.ToShortDateString());
            Console.WriteLine(ow.ToLongDateString());
            Console.WriteLine(ow.AddDays(3).ToLongDateString());
            Console.ReadKey();  
        }
    }
}


namespace Operator_for_Concatenation_of_Strings
{
    class Program
    {
        static void Main(string[] args)
        {
            string csharp = "C#";
            string dotnet = ".NET";
            string csharpDotNet = csharp + dotnet;
            Console.WriteLine(csharpDotNet); 
            string csharpDotNet4 = csharpDotNet + " " + 5;
            Console.WriteLine(csharpDotNet4);

            Console.ReadLine();

            string x, y;

            Console.WriteLine("Enter your first name");
            x = Console.ReadLine();

            Console.WriteLine("Enter your last name");
            y = Console.ReadLine();

            Console.WriteLine("Hello " + x + " " + y);

            Console.ReadLine();
        }
    }
}

namespace Ternary_Operator
{
    class Program
    {
        static void Main(string[] args)
        {
            Console.WriteLine("Enter the First No :");
                
            int x = int.Parse(Console.ReadLine());

            Console.WriteLine("Enter the Second No :");

            int y= int.Parse(Console.ReadLine());

            var result = x > y ? "Firt value is greater than Second No " : "Second is greater then Second no";

            Console.WriteLine(result);

            Console.ReadLine();
        }
    }
}




namespace Logical_Operators
{
    class Program
    {
        static void Main(string[] args)
        {
            bool a = true;
            bool b = false;
            Console.WriteLine(a && b); 
            Console.WriteLine(a || b); 
            Console.WriteLine(!b); 
            Console.WriteLine(b || true); 
            Console.WriteLine((5 > 7) ^ (a == b));
            Console.ReadLine();

        }
    }
}




namespace Structures
{
    class Program
    {

        struct Books
        {
            public string title;
            public string author;
            public string subject;
            public int book_id;
        };

        static void Main(string[] args)
        {
            Books Book1;   /* Declare Book1 of type Book */
            Books Book2;   /* Declare Book2 of type Book */

            /* book 1 specification */
            Book1.title = "C Programming";
            Book1.author = "Nuha Ali";
            Book1.subject = "C Programming Tutorial";
            Book1.book_id = 6495407;

            /* book 2 specification */
            Book2.title = "Telecom Billing";
            Book2.author = "Zara Ali";
            Book2.subject = "Telecom Billing Tutorial";
            Book2.book_id = 6495700;

            /* print Book1 info */
            Console.WriteLine("Book 1 title : {0}", Book1.title);
            Console.WriteLine("Book 1 author : {0}", Book1.author);
            Console.WriteLine("Book 1 subject : {0}", Book1.subject);
            Console.WriteLine("Book 1 book_id :{0}", Book1.book_id);

            Console.ReadKey();

            /* print Book2 info */
            Console.WriteLine("Book 2 title : {0}", Book2.title);
            Console.WriteLine("Book 2 author : {0}", Book2.author);
            Console.WriteLine("Book 2 subject : {0}", Book2.subject);
            Console.WriteLine("Book 2 book_id : {0}", Book2.book_id);

            Console.ReadKey();
        }

    }   
     
}















