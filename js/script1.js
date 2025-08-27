// Updated itemData with ingredients and quantities
const itemData = {
  'Parantha': {
    ingredients: {
      Flour: '100g',
      Water: '200ml',
      Butter: '100ml'
    }
  },
  'Poha': {
    ingredients: {
      Flattened_Rice: '100g',
      Water: '100ml',
      Spice_Mix: '1 tsp',
      Oil: '20g'
    }
  },
  Fruits: {
    ingredients: {
      Fruits: '2 fruits'
    }
  },
  Milk: {
    ingredients: {
      Milk: '200ml',
      Sugar: '1 tbsp'
    }
  },
  Toast: {
    ingredients: {
      Bread: '2 slices',
      Butter: '10g'
    }
  },
  'Yellow Dal': {
    ingredients: {
      Lentil: '150g',
      Spice_Mix: '100g',
      Tomato: '1 medium',

    }
  },
    Rajma: {
    ingredients: {
      Water: "500 ml",
      KidneyBeans: '50g',
      Tomato: '2 slices',
      Onion: '1 slice'
    }
  },
  Rice: {
    ingredients: {
      Rice: '100g',
      Water: '200ml',
    }
  },
  'Aloo Sabzi': {
    ingredients: {
      Potato: '150g',
      Spice_Mix:'3 tbsp',
      Tomato: '1/2 Tomato',
      Oil: '1 tbsp'
    }
  },
  Pasta: {
    ingredients: {
      Pasta: '100g',
      OliveOil: '1 tbsp',
      Garlic: '2 cloves',
      TomatoSauce: '100g',
      Basil: '2 leaves'
    }
  },
  Roti: {
    ingredients: {
      Flour : '100g',
      Water : '50 ml',
      Salt: '1 tsp'
    }
  },
  'Palak Paneer ': {
    ingredients: {
      Paneer: '150g',
      Lemon: '1/2 lemon',
      Oil: '1 tbsp',
      Spinach: '200g'
    }
  },
  'Vegetable Pulao': {
    ingredients: {
      BellPeppers: '2 medium',
      Rice: '100g',
      Broccoli: '100g',
      Carrots: '100g',
      SoySauce: '2 tbsp',
      Oil: '1 tbsp'
    }
  },
  Tinda: {
    ingredients: {
      Tinda: '150g',
      Salt: '3 Tbsp',
      Tomato: '1 medium',
      Spice_Mix: '30g'
    }
  },
  Custard: {
    ingredients: {
      Milk: '500ml',
      Condensed_milk: '500ml',
      Pomegranates: '30g',
      Banana: '1 small',
      WhitePowder: '1/4 cup'
    }
  }
};

let currentPlate = [];  // Array to hold the items on the current plate

function saveMealPlan() {
  const day = document.getElementById('day-selector').value;
  const existingPlans = JSON.parse(localStorage.getItem('mealPlan')) || {};

  // Initialize the day as an array if not already
  if (!Array.isArray(existingPlans[day])) {
    existingPlans[day] = [];
  }

  // Add the current plate as a new meal plan entry
  const newMealPlan = currentPlate.map(item => item.name);
  existingPlans[day].push(newMealPlan);

  // Save back to localStorage
  localStorage.setItem('mealPlan', JSON.stringify(existingPlans));

  alert(`Meal plan added for ${day}!`);

  currentPlate = []; // Clear plate
  renderPlate();     // Update plate UI
  renderSavedMeals(); // Refresh saved meals
}
function renderSavedMealsFromLocalStorage() {
  const savedPlans = JSON.parse(localStorage.getItem('mealPlan')) || {};
  const plateList = document.getElementById('saved-meals-list');
  if (!plateList) return;

  plateList.innerHTML = ''; // Clear current list

  for (const [day, meals] of Object.entries(savedPlans)) {
    const li = document.createElement("li");
    li.textContent = `${day}: ${meals.join(', ')}`;
    plateList.appendChild(li);
  }
}
function renderSavedMeals() {
  const savedPlans = JSON.parse(localStorage.getItem('mealPlan')) || {};
  const list = document.getElementById('saved-meals-list');
  list.innerHTML = '';

  for (const day in savedPlans) {
    const mealsForDay = savedPlans[day];

    mealsForDay.forEach((mealItems, index) => {
      const li = document.createElement('li');
      li.textContent = `${day} (Meal ${index + 1}): ${mealItems.join(', ')}`;
      list.appendChild(li);
    });
  }
}

window.addEventListener('DOMContentLoaded', () => {
  const savedPlans = JSON.parse(localStorage.getItem('mealPlan')) || {};
  const list = document.getElementById('saved-meals-list');

  list.innerHTML = ''; // Clear the list first

  for (const [day, meals] of Object.entries(savedPlans)) {
    const li = document.createElement('li');
    li.textContent = `${day}: ${meals.join(', ')}`;
    list.appendChild(li);
  }
});
// Function to generate shopping list
function generateShoppingList() {
  const shoppingList = document.getElementById("stock-list");
  if (shoppingList) {
    shoppingList.innerHTML = ""; // Only if element exists
  }

  const stockData = [];

  currentPlate.forEach(item => {
    const ingredients = itemData[item.name]?.ingredients;
    if (ingredients) {
      const ingredientList = document.createElement("ul");
      ingredientList.textContent = `${item.name}:`;

      for (let ingredient in ingredients) {
        const li = document.createElement("li");
        li.textContent = `${ingredient}: ${ingredients[ingredient]}`;
        ingredientList.appendChild(li);

        stockData.push({ ingredient, quantity: ingredients[ingredient] });
      }

      if (shoppingList) {
        shoppingList.appendChild(ingredientList);
      }
    }
  });

  // save to local storage
  localStorage.setItem("generatedStockList", JSON.stringify(stockData));
  console.log("Saved to localStorage:", stockData); // 

  // Optional POST request
  fetch("save_stock_list.php", {
    method: "POST",
    headers: { "Content-Type": "application/json" },
    body: JSON.stringify(stockData)
  })
    .then(response => response.text())
    .then(data => console.log("Stock list sent to backend"))
    .catch(error => console.error("Error sending stock list:", error));
}

// Drag and drop setup for draggable items
document.querySelectorAll('.draggable-items li').forEach(item => {
  item.addEventListener('dragstart', (e) => {
    e.dataTransfer.setData('text/plain', item.dataset.name);
  });
});

const droppableArea = document.getElementById("plate-items");
droppableArea.addEventListener('dragover', (e) => {
  e.preventDefault();
});

droppableArea.addEventListener('drop', (e) => {
  e.preventDefault();
  
  const itemName = e.dataTransfer.getData('text/plain');
  const itemCategory = e.target.closest('ul').id;

  if (!currentPlate.some(item => item.name === itemName)) {
    currentPlate.push({
      name: itemName,
      category: itemCategory
    });

    renderPlate();
  }
});

function renderPlate() {
  droppableArea.innerHTML = '';
  currentPlate.forEach(item => {
    const li = document.createElement("li");
    li.textContent = item.name;
    droppableArea.appendChild(li);
  });
}
document.getElementById('generate-stock-list').addEventListener('click', generateShoppingList);
window.addEventListener('DOMContentLoaded', () => {
  renderSavedMeals();
});



