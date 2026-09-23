<?php
  $hiddenGreeting = "Good Job!";
?>

<script>
  function buttonClick() {
    if (document.getElementById("greetingButton").textContent == "Click for Greeting") {
      document.getElementById("greetingButton").textContent = "<?php echo $hiddenGreeting; ?>";
    } else {
      document.getElementById("greetingButton").textContent = "Click for Greeting";
    }
  }

</script>

<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bootstrap demo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="styles.css">
  </head>
  <body>

    <div id = "top">
      <h2>Greeting Card</h2>
      <button onclick = "buttonClick()" type="button" class="btn btn-success" id = "greetingButton">Click for Greeting</button>
      
    </div>

    <div id="bottom">
      <h2>Technologies Used</h2>
      <table id ="table" class="table">
        <thead>
        <tr>
          <th scope="col">Technologies Used</th>
          <th scope="col">Description</th>
        </tr>
  </thead>
  <tbody>
    <tr>
      <th scope="row">HTML</th>
      <td>For main structure of the website</td>
    </tr>
    <tr>
      <th scope="row">CSS</th>
      <td>Designing the appearance of the website and margins</td>
    </tr>
    <tr>
      <th scope="row">JavaScript</th>
      <td>Functionality of the button</td>
    </tr>

    <tr>
      <th scope="row">PHP</th>
      <td>Declaration of the Greeting Message variable</td>
    </tr>

    <tr>
      <th scope="row">Bootstrap</th>
      <td>For the table boilerplate</td>
    </tr>
      </tbody>
      </table>



    </div>
  </body>
</html>