-- Select the database to use
USE database_name;

-- Select customer names and their cities from the Customers table
SELECT CustomerName, City FROM Customers;

-- Select all columns from the Customers table
SELECT * FROM Customers;

-- Select distinct (unique) countries from the Customers table
SELECT DISTINCT Country FROM Customers;

-- Select all customers from Mexico
SELECT * FROM Customers WHERE Country='Mexico';

-- Select all products ordered by price in descending order
SELECT * FROM Products ORDER BY Price DESC;

-- Select customers in Germany, Berlin, and postal codes greater than 1200
SELECT * FROM Customers WHERE Country = 'Germany' AND City = 'Berlin' AND PostalCode > 1200;

-- Select customers from either Germany or Spain
SELECT *FROM Customers WHERE Country = 'Germany' OR Country = 'Spain';

-- Select payments made by specific customers
SELECT * FROM payment WHERE customer_id IN (5, 42, 53, 60);

-- Select customers that are not from Spain
SELECT * FROM Customers WHERE NOT Country = 'Spain';

-- Select customers where the address is NULL (missing)
SELECT CustomerName, ContactName, Address FROM Customers WHERE Address IS NULL;

-- Select customers where the address is NOT NULL (exists)
SELECT CustomerName, ContactName, Address FROM Customers WHERE Address IS NOT NULL;

-- Insert a new customer into the Customers table
INSERT INTO Customers (CustomerName, ContactName, Address, City, PostalCode, Country) VALUES ('Cardinal', 'Tom B. Erichsen', 'Skagen 21', 'Stavanger', '4006', 'Norway');

-- Update contact name and city for customer with ID = 1
UPDATE Customers SET ContactName = 'Alfred Schmidt', City = 'Frankfurt' WHERE CustomerID = 1;

-- Delete the customer named 'Alfreds Futterkiste'
DELETE FROM Customers WHERE CustomerName = 'Alfreds Futterkiste';

-- Select the top 3 customers (SQL Server syntax only)
SELECT TOP 3 * FROM Customers;

-- Fetch the first 3 rows from the Customers table (standard SQL)
SELECT * FROM Customers FETCH FIRST 3 ROWS ONLY;

-- Fetch the last 3 rows from the Customers table (not standard; may require DB-specific syntax)
SELECT * FROM Customers FETCH LAST 3 ROWS ONLY;

-- Select the first 3 customers using LIMIT (MySQL/PostgreSQL)
SELECT * FROM Customers LIMIT 3;

-- Convert customer name to uppercase, contact name to lowercase, and get length of contact name
SELECT UPPER(CustomerName) as CustomerName ,lower(ContactName) as ContactName,length(ContactName) as Length FROM Customers;

-- Remove leading and trailing spaces from customer name
SELECT trim(CustomerName) FROM Customers;

-- Concatenate city and country with a space
SELECT CONCAT(City," ",Country) FROM Customers;

-- Replace 'Horn' with 'Eazy' in customer names
SELECT REPLACE(CustomerName, 'Horn', 'Eazy') AS modified_data FROM Customers;

-- Extract the domain part from employee emails (assumes email format)
SELECT SUBSTRING (email, POSITION ('@' IN email) FROM employees + 1) from employees;

-- Get the maximum product price
SELECT MAX(Price) FROM Products;

-- Get the minimum product price
SELECT MIN(Price) FROM Products;

-- Get the average product price
SELECT AVG(Price) FROM Products;

-- Count the total number of products
SELECT COUNT(*) FROM Products;

-- Calculate the total quantity from OrderDetails
SELECT SUM(Quantity) FROM OrderDetails;

-- Select customers where the city starts with 'L' and has exactly 6 letters
SELECT * FROM Customers WHERE City LIKE 'L_____';

-- Select customers where the city contains 'L' anywhere
SELECT * FROM Customers WHERE city LIKE '%L%';

-- Select customers whose names start with 'La'
SELECT * FROM Customers WHERE CustomerName LIKE 'La%';

-- Select customers whose names end with 'a'
SELECT * FROM Customers WHERE CustomerName LIKE '%a';

-- Select customers whose names contain 'or'
SELECT * FROM Customers WHERE CustomerName LIKE '%or%';

-- Select customers whose names start with 'a' followed by any two characters
SELECT * FROM Customers WHERE CustomerName LIKE 'a__%';

-- Match single pattern inside underscores (not standard SQL; example only)
SELECT * FROM table_name WHERE column_name LIKE '_pattern_';

-- Match records starting with 'a', 'b', or 'c'
SELECT * FROM table_name WHERE column_name LIKE '[abc]%';

-- Match records not starting with 'a', 'b', or 'c'
SELECT * FROM table_name WHERE column_name LIKE '[^abc]%';

-- Match records starting with any lowercase letter
SELECT * FROM table_name WHERE column_name LIKE '[a-z]%';

-- Select products with price between 10 and 20
SELECT * FROM Products WHERE Price BETWEEN 10 AND 20;

-- Alias ProductName column as Products
SELECT ProductName AS Products FROM Products;

-- Alias customer and contact names with descriptive labels
SELECT CustomerName AS Customer, ContactName AS "Contact Person" FROM Customers;

-- Combine city lists from Customers and Suppliers, remove duplicates, and order by city
SELECT City FROM Customers UNION SELECT City FROM Suppliers ORDER BY City;

-- Count customers per country
SELECT COUNT(CustomerID), Country FROM Customers GROUP BY Country;

-- Group orders by customer and show total purchases greater than 1000
SELECT customer_id, SUM(total_price) AS total_purchases FROM orders GROUP BY customer_id HAVING SUM(total_price) > 1000;

-- Union of customer and supplier cities, ordered
SELECT City FROM Customers UNION SELECT City FROM Suppliers ORDER BY City;

-- Select supplier names where there is a product priced exactly at 22
SELECT SupplierName FROM Suppliers WHERE EXISTS (SELECT ProductName FROM Products WHERE Products.SupplierID = Suppliers.supplierID AND Price = 22);

-- Select product names where product ID matches any in order details with quantity 10
SELECT ProductName FROM Products WHERE ProductID = Any (SELECT ProductID FROM OrderDetails WHERE Quantity = 10);

-- Select product names where product ID matches all entries with quantity 10
SELECT ProductName FROM Products WHERE ProductID = ALL (SELECT ProductID FROM OrderDetails WHERE Quantity = 10);

-- Select all product names (ALL here has no filtering effect)
SELECT ALL ProductName FROM Products WHERE TRUE;

-- Create a backup of the Customers table
SELECT * INTO CustomersBackup2017 FROM Customers;

-- Insert supplier data into Customers table
INSERT INTO Customers (CustomerName, City, Country) SELECT SupplierName, City, Country FROM Suppliers;

-- Calculate inventory value using UnitPrice and stock info, handling NULLs
SELECT ProductName, UnitPrice * (UnitsInStock + IFNULL(UnitsOnOrder, 0)) FROM Products;

-- Same as above, using ISNULL (SQL Server)
SELECT ProductName, UnitPrice * (UnitsInStock + ISNULL(UnitsOnOrder, 0)) FROM Products;

-- Explanation of SQL logical operators and joins

-- ALL: TRUE if all subquery values satisfy the condition
-- AND: TRUE if all combined conditions are true
-- ANY: TRUE if any subquery value satisfies the condition
-- BETWEEN: TRUE if value is within a range
-- EXISTS: TRUE if subquery returns any row
-- IN: TRUE if value is in a list
-- LIKE: TRUE if value matches a pattern
-- NOT: TRUE if condition is false
-- OR: TRUE if any condition is true
-- SOME: SAME as ANY

-- INNER JOIN returns matching records from both tables
-- LEFT JOIN returns all from left table, matching from right
-- RIGHT JOIN returns all from right table, matching from left
-- FULL OUTER JOIN returns all records with match in either table

SELECT * FROM table1 NATURAL JOIN table2;( Used by Psql & Mysql Only)


SELECT testproduct_id, product_name, category_name FROM testproduct CROSS JOIN categories;
-- Retrieve all possible combinations of products and categories (Cartesian product)

-- Join products with categories to get category names
SELECT ProductID, ProductName, CategoryName FROM Products INNER JOIN Categories ON Products.CategoryID = Categories.CategoryID;

-- Left join customers with orders
SELECT Customers.CustomerName, Orders.OrderID FROM Customers LEFT JOIN Orders ON Customers.CustomerID=Orders.CustomerID ORDER BY Customers.CustomerName;

-- Right join orders with employees
SELECT Orders.OrderID, Employees.LastName, Employees.FirstName FROM Orders RIGHT JOIN Employees ON Orders.EmployeeID = Employees.EmployeeID ORDER BY Orders.OrderID;

-- Full outer join customers with orders
SELECT Customers.CustomerName, Orders.OrderID FROM Customers FULL OUTER JOIN Orders ON Customers.CustomerID=Orders.CustomerID ORDER BY Customers.CustomerName;

-- Get customers who made orders but no payments (only available in some SQL dialects)
SELECT customerNumber FROM orders MINUS SELECT customerNumber FROM payments; -- Differ Data

-- Get common data between two tables
SELECT column1, column2 FROM table1 INTERSECT SELECT column1, column2 FROM table2; -- Common Data

-- Combine two datasets and remove duplicates
SELECT column_name(s) FROM table1 UNION SELECT column_name(s) FROM table2;

-- Combine two datasets and keep duplicates
SELECT column_name(s) FROM table1 UNION ALL SELECT column_name(s) FROM table2;

-- Get substring from string: from position 1, 3 characters
SUBSTR(string, start_position, length) -- e.g., select substr(name,1,3) from student;

-- Not equal to
<> -- IS NOT EQUAL in SQL

-- Round price to 2 decimal places
SELECT product_name, ROUND(price, 2) AS rounded_price FROM products;

-- Ceil function returns the next highest integer
SELECT product_name, price, CEILING(price) AS price_ceiled FROM products;

-- Get the length (number of characters) of the values in the 'name' column from the 'student' table (Psql & Mysql Only)
SELECT length(name) FROM student;

-- Get the length (number of characters) of the values in the 'name' column from the 'student' table (Sql Ony)
SELECT len(name) FROM student;

-- Using CURRENT_TIMESTAMP

SELECT CURRENT_TIMESTAMP;  (Psql)

SELECT NOW(); (MySql)

SELECT GETDATE();  (Sql)

-- Using Current date

SELECT CURRENT_DATE;  (Psql)

select CURDATE(); (MySql)

select CONVERT(date, GETDATE()); (Sql)

SELECT DATEDIFF(MONTH, '2024-01-01', '2025-04-18') AS months_difference; (Sql)

SELECT PERIOD_DIFF(DATE_FORMAT('2025-04-18', '%Y%m'), DATE_FORMAT('2024-01-01', '%Y%m')) AS months_difference;

SELECT FLOOR(2.9) FROM table; (Sql)
-- Explanation: Returns 2 because `FLOOR` removes the decimal portion without rounding 

SELECT TRUNCATE(2.9, 0); (Mysql)

-- Check if supplier sells a product with a specific price
SELECT SupplierName 
FROM Suppliers 
WHERE EXISTS (
    SELECT ProductName 
    FROM Products 
    WHERE Products.SupplierID = Suppliers.SupplierID 
    AND Price = 22
);

-- Find product names where the product ID matches any with quantity 10
SELECT ProductName 
FROM Products 
WHERE ProductID = ANY (
    SELECT ProductID 
    FROM OrderDetails 
    WHERE Quantity = 10
);

-- Find product names where the product ID matches all with quantity 10
SELECT ProductName 
FROM Products 
WHERE ProductID = ALL (
    SELECT ProductID 
    FROM OrderDetails 
    WHERE Quantity = 10
);

-- Select all product names (redundant use of ALL but valid syntax)
SELECT ALL ProductName FROM Products WHERE TRUE;

-- Create a backup of the Customers table
SELECT * INTO CustomersBackup2017 FROM Customers;

-- Insert into Customers by copying from Suppliers
INSERT INTO Customers (CustomerName, City, Country) 
SELECT SupplierName, City, Country FROM Suppliers;

-- Calculate stock value using COALESCE for null safety
SELECT ProductName, UnitPrice * (UnitsInStock + COALESCE(UnitsOnOrder, 0)) AS stock_value 
FROM Products;

-- Alternative using IFNULL (MySQL-style)
SELECT ProductName, UnitPrice * (UnitsInStock + IFNULL(UnitsOnOrder, 0)) AS stock_value 
FROM Products;

SELECT  product_id, product_name, price,
    CASE 
        WHEN price < 50 THEN 'Low'
        WHEN price BETWEEN 50 AND 150 THEN 'Medium'
        WHEN price > 150 THEN 'High'
        ELSE 'Unknown'
    END AS price_category
FROM products;

SELECT ABS(IFNULL(SUM(CASE WHEN party.level3 IN (34, 50, 51, 52) AND party.cityarea = $company_id THEN credit - debit END), 0)) AS sale,
ABS(IFNULL(SUM(CASE WHEN party.level3 IN (54, 55, 56, 57, 58, 59, 60, 61, 62, 114, 115, 116) AND party.cityarea = $company_id THEN credit - debit END), 0)) AS net
FROM pledger INNER JOIN party ON pledger.pid = party.pid  WHERE date BETWEEN '".$from ."' AND '".$to."'";