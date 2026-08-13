<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
    </head>

    <body>
        <?php
        
            $title = "Cuales - DOST Lvl Up";
            $header = "<h3>Page 3 - DOST Lvl Up</h3>";
            $description = "This was when we went to Ilocos Norte for the DOST Lvl Up 2.0 Game Dev Challenge with our game Climb-It<br>";
            $dostPhoto = "https://scontent.fceb2-2.fna.fbcdn.net/v/t39.30808-6/585408716_1274130574752577_5331702627675470155_n.jpg?stp=dst-jpg_tt6&cstp=mx2048x1281&ctp=s2048x1281&_nc_cat=105&_nc_map=urlgen_bucketless&ccb=1-7&_nc_sid=127cfc&_nc_eui2=AeH0oiya32BquQixaCTzLf25XVXDad1-521dVcNp3X7nbbj3prJOF6O0DPweQT2T06qo67N2KVNj_rpdQsehi4vW&_nc_ohc=00yqoW0f6gEQ7kNvwFg0msa&_nc_oc=AdrEeYt5Jrxn1WQHMEW61iaBgI8mrdSUtZL_KAo0gW63CVVxXhWY-e8LFEgX2XPrSnb7jmDboB4BEm0zzXSpT3gN&_nc_zt=23&_nc_ht=scontent.fceb2-2.fna&_nc_gid=hj6SWUrkfAzwOJzoZks7DA&_nc_ss=7b2a8&oh=00_AQHgzI4fE3jBOdDtlkMIOD1FCBfrrQmw-NVlseurEPR0Ow&oe=6A83A507";

            echo "<title>{$title}</title>";
            echo $title;
            echo "<br>";
            echo $header;
            echo "<p>{$description}</p>";
            echo '<img src="' . $dostPhoto . '" alt="DOST Lvl Up" width="650">';

        ?>

        <br><br>
        <a href="page1.php">Page 1 - Name</a>
        <br>
        <a href="page2.php">Page 2 - The Howl</a>

    </body>

</html>
