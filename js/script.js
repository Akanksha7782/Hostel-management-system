

function uploadNotice() {
    let fileInput = document.getElementById("notice-file");
    let uploadMessage = document.getElementById("upload-message");

    if (fileInput.files.length === 0) {
        uploadMessage.textContent = "Please select a PDF file to upload.";
        uploadMessage.style.color = "red";
        return;
    }

    let file = fileInput.files[0];

    if (file.type !== "application/pdf") {
        uploadMessage.textContent = "Only PDF files are allowed.";
        uploadMessage.style.color = "red";
        return;
    }

    // Simulating upload (In a real system, send this file to the server)
    let noticeList = document.getElementById("notice-list");
    let newNotice = document.createElement("li");
    newNotice.innerHTML = <a href="#" target="_blank">${file.name} - ${new Date().toLocaleDateString()}</a>;
    noticeList.prepend(newNotice);

    uploadMessage.textContent = "Notice uploaded successfully!";
    uploadMessage.style.color = "green";
    
    fileInput.value = ""; // Reset input
}

document.getElementById("show-password").addEventListener("change", function () {
    let passwordField = document.getElementById("password");
    if (this.checked) {
        passwordField.type = "text";
    } else {
        passwordField.type = "password";
    }
});

document.addEventListener('DOMContentLoaded', function() {
    fetch('load_meals.php')
        .then(response => response.json())
        .then(data => {
            const mealPlanner = document.getElementById('meal-planner');
            data.forEach(day => {
                const dayDiv = document.createElement('div');
                dayDiv.classList.add('meal-day');
                dayDiv.innerHTML = `
                    <h3>${day.day}</h3>
                    <div class="meal-type">Breakfast: ${day.breakfast}</div>
                    <div class="meal-type">Lunch: ${day.lunch}</div>
                    <div class="meal-type">Snacks: ${day.snacks}</div>
                    <div class="meal-type">Dinner: ${day.dinner}</div>
                `;
                mealPlanner.appendChild(dayDiv);
            });
        })
        .catch(error => console.error('Error loading meals:', error));
});



