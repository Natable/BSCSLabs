<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    
    <p id = "content"> </p>

    <input type="text" id = "name" placeholder = "Enter your name">
    <button onclick = "closeMessage(), hello()">Submit</button>

    <script>
        function hello(){
            var name = document.getElementById('name').value;
            document.getElementById('content').innerHTML = "Hello " + name;
        }

        function closeMessage(){
            alert("Goodbye");
        }

    </script>

    <!-- <img src = "one.png" id = "image" alt="">

    <button onclick ="document.getElementById('image').src = 'one.png', hello();">On</button>
    <button onclick ="document.getElementById('image').src = 'window.png', hi();">Off</button>

    <script>
        function hello(){
            alert("Hello World");
        }

        function hi(){
            alert("Hi World");
        }
    </script> -->
</body>
</html>