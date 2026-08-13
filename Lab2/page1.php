<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
    </head>

    <body>
        <?php
        
            $title = "Cuales - Main Page";
            $header = "<h3>Page 1 - Welcome to Cuales Website</h3>";
            $description = "My name is Nathaniel Manuel Cuales and I am a student of Bachelor of Science in Computer Science - Major in Game Development and I made this website for my CBAD subject :3<br>";
            $myPhoto = "https://scontent.fmnl13-1.fna.fbcdn.net/v/t39.30808-6/656875593_2965398323662769_4750761230749411526_n.jpg?stp=dst-jpg_tt6&cstp=mx1365x2048&ctp=s1365x2048&_nc_cat=107&_nc_map=urlgen_bucketless&ccb=1-7&_nc_sid=a5f93a&_nc_eui2=AeEzMWkhcYZxxjkncJMWu9udSoHHPlAsu6dKgcc-UCy7p_rxd8nfHDJ62OAViBIg3JPBlH4X667z7bo_VrXFVpJ-&_nc_ohc=Sf_Qd6BUq9YQ7kNvwFgMzFy&_nc_oc=Adqi3YmtL7_a1uly76SViMvLWde4YXEQu80M48HnC9Z_mPGlquucJSBYWdAmq9vljBrMYa2QCayB5x2hprx1gYvq&_nc_zt=23&_nc_ht=scontent.fmnl13-1.fna&_nc_gid=RPAmCVhu95v_drM8AsGXPw&_nc_ss=7b2a8&oh=00_AQEOHJr8MjhZ3VQ1FvKjRPVeKPXSfR0pu55IF5coFGWLtA&oe=6A839E72";

            echo "<title>{$title}</title>";
            echo $title;
            echo "<br>";
            echo $header;
            echo "<p>{$description}</p>";
            echo '<img src="' . $myPhoto . '" alt="Profile Photo" width="350">';
      
        ?>

        <br><br>
        <a href="page2.php">Page 2 - The Howl</a>
        <br>
        <a href="page3.php">Page 3 - DOST Lvl Up</a>

    </body>

</html>