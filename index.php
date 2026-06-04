<!DOCTYPE html>
<html lang="en">
<head>  
<meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cat Gallery API Project</title>
    <link rel="stylesheet" href="style.css">
</html>
</head>

<body>

<header>
    <h1>Cat Gallery</h1>
    <p>PHP + API Integration Assignment</p>
</header>

<main>
    <button onclick="loadCats()">Load Cats</button>

    <div id="output"></div>
</main>

<script>
function loadCats() {

      document.getElementById("output").innerHTML = "Loading...";

    fetch("api.php")
    .then(res => res.json())
    .then(data => {

        let html = "";

        data.forEach(cat => {
            html += `
                <div class="card">
                    <img src="${cat.url}" alt="Cat Image">
                </div>
            `;
        });

        document.getElementById("output").innerHTML = html;
    })
    .catch(() => {
        document.getElementById("output").innerHTML = "Error loading data";
    });
}
</script>

</body>
</html>