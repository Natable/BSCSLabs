<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
    </head>
    <body>
        <?php
        
            $title = "Cuales - The Howl";
            $header = "<h3>Page 2 - The Howl</h3>";
            $description = "I am currently the Associate Editor of The Howl - the Official Student Publication of the College of Computing Studies<br>";
            $theHowlPhoto = "https://scontent.fceb2-1.fna.fbcdn.net/v/t39.99422-6/733964178_1063861992735542_8159217935419277718_n.png?stp=dst-jpg_tt6&cstp=mx2048x2048&ctp=s2048x2048&_nc_cat=107&_nc_map=urlgen_bucketless&ccb=1-7&_nc_sid=127cfc&_nc_eui2=AeFJEOVu7vO6UdXONLQo8j5Wdu591AB6yS927n3UAHrJL-vrkoc3uXvEuai0MRfgYCxlozAIL8bqwbGQYw6MAJws&_nc_ohc=F_m8SbyDGtIQ7kNvwFSf9Qi&_nc_oc=AdpJYxErpEof_RgOZZXB-4UoRlDIvQzxarN7Sc3Y-nc_HDcyezA5E6vwEN2_1QCyD66RUjmo4R6G8xuxALQe6DSW&_nc_zt=14&_nc_ht=scontent.fceb2-1.fna&_nc_gid=9EF8Jeok6y65AZm2y5fj3w&_nc_ss=7b2a8&oh=00_AQE9-hRmojLqcGf-IjOBA53_85OSy-t41t7SSr2pr_kJ6w&oe=6A839DEE";

            echo "<title>{$title}</title>";
            echo $title;
            echo "<br>";
            echo $header;
            echo "<p>{$description}</p>";
            echo '<img src="' . $theHowlPhoto . '" alt="The Howl" width="650">';

        ?>

        <br><br>
        <a href="page1.php">Page 1 - Name</a>
        <br>
        <a href="page3.php">Page 3 - DOST Lvl Up</a>
    
    </body>

</html>