<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Food Management</title>
    <link rel="stylesheet" href="../css/styles12.css">
    <style>
        body {
    font-family: Arial, sans-serif;
    background-color: #5151d8eb;
    color: #c6a95a;
    padding: 20px;
  }
    </style>
</head>
<body>
    <div class="Stock List">
        <h2>Stock List</h2>
        <ul id="stock-list"></ul>
    </div>
    <div class="container">
        <div class="header">
            
            <span class="symbol" style="color: rgb(197, 50, 50);font-size: 79px;font-weight: bolder;">🍽️</span>
                        <h2>Food Management</h2>
            <span class="symbol" style="color: rgb(197, 50, 50);font-size: 79px;font-weight: bolder;">🍽️</span>
            <a href="wDashboard.php" class="inline-btn">Go back to Dashboard</a>
        </div>
        <form action="php/save_stock.php" method="post"> 
            <label for="hostel">Hostel:</label>
            <input type="text" id="hostel" name="hostel" required>

            <label for="Ingredient">Ingredient:</label>
            <input type="text" id="Ingredient" name="Ingredient" required>

            <label for="Quantity">Quantity:</label>
            <input type="text" id="Quantity" name="Quantity" required>

            <button type="submit">Submit</button>
            <br>
        
        </form>
    </div>
    <script>
        window.addEventListener('DOMContentLoaded', () => {
          const listElement = document.getElementById("stock-list");
          const savedStockList = JSON.parse(localStorage.getItem("generatedStockList") || "[]");
      
          console.log("Loaded from localStorage:", savedStockList); //  DEBUG
      
          listElement.innerHTML = ""; // Clear old content
      
          if (savedStockList.length === 0) {
            const li = document.createElement("li");
            li.textContent = "No stock list available.";
            listElement.appendChild(li);
          } else {
            savedStockList.forEach(item => {
              const li = document.createElement("li");
              li.textContent = `${item.ingredient}: ${item.quantity}`;
              listElement.appendChild(li);
            });
          }
        });
      </script>
      
      
</body>

</html>