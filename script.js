// Script to handle form validation and dynamic DOM manipulation 
// (Unit IV - JavaScript & DOM Requirements)

/**
 * Validates the registration form on register.html
 * Demonstrates: Variables, Decision Making Statements, Popup (alert)
 */
function validateForm() {
    let fullName = document.getElementById("fullName").value.trim();
    let email = document.getElementById("email").value.trim();
    let bloodGroup = document.getElementById("bloodGroup").value;
    
    // Basic decision making / validation
    if (fullName === "") {
        alert("Please enter your full name."); // Popup (alert) requirement
        return false;
    }
    
    if (email === "") {
        alert("Please enter your email address.");
        return false;
    }

    // Simple email validation using string methods (checking for @)
    if (email.indexOf("@") === -1 || email.indexOf(".") === -1) {
        alert("Please enter a valid email containing '@' and '.'");
        return false;
    }

    if (bloodGroup === "") {
        alert("Please select a blood group.");
        return false;
    }

    // We no longer manually save to localStorage because process.php handles MySQL insertion.
    // Return true to allow form submission to process.php
    return true;
}

/**
 * Database Initialization (Now handled by MySQL)
 */
// Removed Initial seed as we use fetch_donors.php

/**
 * Searches and displays donors on search.html
 * Demonstrates: Fetch API, Loops, Functions, DOM Introduction
 */
async function searchDonors() {
    // Get values from search inputs
    let searchBloodGroup = document.getElementById("searchBloodGroup").value;
    let searchCity = document.getElementById("searchCity").value.trim().toLowerCase();
    
    // Get DOM container where results will be injected
    let resultsContainer = document.getElementById("searchResults");
    
    // Clear previous results and show loading
    resultsContainer.innerHTML = "<div class='col-12 text-center my-3'>Loading donors from Database...</div>";
    
    try {
        // Fetch donors from MySQL via our PHP API
        let response = await fetch('fetch_donors.php');
        let currentDonors = await response.json();
        
        resultsContainer.innerHTML = "";
    
    // Filter array using a loop
    let matchedDonors = [];
    for (let i = 0; i < currentDonors.length; i++) {
        let donor = currentDonors[i];
        
        let matchBlood = (searchBloodGroup === "All" || donor.bloodGroup === searchBloodGroup);
        let matchCity = (searchCity === "" || donor.city.toLowerCase().includes(searchCity));
        
        if (matchBlood && matchCity) {
            matchedDonors.push(donor);
        }
    }
    
    // DOM Manipulation to display results
    if (matchedDonors.length === 0) {
        resultsContainer.innerHTML = `<div class="col-12"><div class="alert alert-warning">No donors found matching your criteria.</div></div>`;
    } else {
        matchedDonors.forEach(donor => {
            // Create a column div
            let colDiv = document.createElement("div");
            colDiv.className = "col-md-6 col-lg-4";
            
            // Create inner HTML for the card
            colDiv.innerHTML = `
                <div class="card donor-card shadow-sm">
                    <div class="card-body">
                        <h5 class="card-title">${donor.name}</h5>
                        <h6 class="card-subtitle mb-2 text-muted">Blood Group: <strong class="text-danger">${donor.bloodGroup}</strong></h6>
                        <p class="card-text mb-1"><strong>City:</strong> ${donor.city}</p>
                        <p class="card-text"><strong>Contact:</strong> ${donor.contact}</p>
                    </div>
                </div>
            `;
            
            // Append the new element to the DOM
            resultsContainer.appendChild(colDiv);
        });
    } // closes else
    } catch (error) {
        resultsContainer.innerHTML = `<div class="col-12"><div class="alert alert-danger">Error connecting to Database. Are you running XAMPP?</div></div>`;
        console.error(error);
    }
}

// Initial Population of the Search Grid when on search page
if (document.getElementById("searchResults")) {
    // Display all donors initially
    searchDonors();
}
