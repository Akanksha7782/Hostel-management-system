
  


<html lang="en">
    <head>
      <meta charset="UTF-8">
      <meta name="viewport" content="width=device-width, initial-scale=1.0">
      <title>WeeklyMealPlan</title>
      <link rel="stylesheet" href="../css/styles12.css">
    </head>
    <body>
    
    <h1>Weekly Meal Plan</h1>
    
    <!-- Instructions Area -->
    <div class="instructions">
      <h2>How to Use Weekly Meal Plan</h2>
      <ol>
        <li>Select your meals for each day of the week.</li>
        <li>Generate your stock list for the selected meals.</li>
        <li>Save your meal plan once you've selected meals for each day.</li>
        <li>Repeat the process for each day until you have a complete meal plan for the week.</li>
      </ol>
    </div>
    
    <!-- Container for Meal Options and Plate -->
    <div class="row">
      <!-- Meal Options -->
      <div class="meal-options">
        <h2>Meal Options</h2>
        <div>
          <h3>Breakfast</h3>
          <ul id="breakfast-options" class="draggable-items">
            <li draggable="true" data-category="Breakfast" data-name="Parantha">Parantha</li>
            <li draggable="true" data-category="Breakfast" data-name="Poha">Poha</li>
            <li draggable="true" data-category="Breakfast" data-name="Fruits">Fruits</li>
            <li draggable="true" data-category="Breakfast" data-name="Milk">Milk</li>
            <li draggable="true" data-category="Breakfast" data-name="Toast">Toast</li>
          </ul>
        </div>
        <div>
          <h3>Lunch</h3>
          <ul id="lunch-options" class="draggable-items">
            <li draggable="true" data-category="Lunch" data-name="Yellow Dal">Yellow Dal</li>
            <li draggable="true" data-category="Lunch" data-name="Rajma">Rajma</li>
            <li draggable="true" data-category="Lunch" data-name="Rice">Rice</li>
            <li draggable="true" data-category="Lunch" data-name="Aloo Sabzi">Aloo Sabzi</li>
            <li draggable="true" data-category="Lunch" data-name="Pasta">Pasta</li>
          </ul>
        </div>
        <div>
          <h3>Dinner</h3>
          <ul id="dinner-options" class="draggable-items">
            <li draggable="true" data-category="Dinner" data-name="Roti">Roti</li>
            <li draggable="true" data-category="Dinner" data-name="Palak Paneer">Palak Paneer</li>
            <li draggable="true" data-category="Dinner" data-name="Vegetable Pulao">Vegetable Pulao</li>
            <li draggable="true" data-category="Dinner" data-name="Tinda">Tinda</li>
            <li draggable="true" data-category="Dinner" data-name="Custard">Custard</li>
          </ul>
        </div>
      </div>
    
      <!-- Plate -->
      <div class="plate">
        <h2>Your Plate</h2>
        <select id="day-selector">
          <option value="Monday">Monday</option>
          <option value="Tuesday">Tuesday</option>
          <option value="Wednesday">Wednesday</option>
          <option value="Thursday">Thursday</option>
          <option value="Friday">Friday</option>
          <option value="Saturday">Saturday</option>
          <option value="Sunday">Sunday</option>
        </select>
        <ul id="plate-items" class="droppable-area"></ul>
        <button onclick="saveMealPlan()">Save Meal Plan</button>
      </div>
    </div>
    
     <!-- Container for Shopping List and Saved Meals -->
     <div class="row">
      <!-- Shopping List -->
      <div class="Stock List">
        <h2>Stock List</h2>
        <ul id="stock-list"></ul>
        <button onclick="generateShoppingList()">Generate Stock List</button>
        <button onclick="saveMealPlan()">Save Meal Plan</button>
      </div>
    
    
      <!-- Suggestions -->
      <div class="saved-meals">
        <h2>Saved Meals</h2>
        <ul id="saved-meals-list"></ul>
      </div>
    </div>
    
    <script src="../js/script1.js"></script>
    </body>
    </html>
    