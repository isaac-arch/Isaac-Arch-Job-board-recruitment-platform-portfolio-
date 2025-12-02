// ===== SIMPLE ALERT =====
function welcomeMessage() {
    alert("Welcome to the Job Portal");
}

// ===== CONFIRM DELETE =====
function confirmDelete() {
    return confirm("Are you sure you want to delete this job?");
}

// ===== SIMPLE FORM VALIDATION =====
function validateForm() {
    let title = document.getElementById("title");
    
    if (title && title.value.trim() === "") {
        alert("Job title is required");
        return false;
    }
    return true;
}

// ===== SEARCH FILTER FOR JOBS =====
function searchJobs() {
    let input = document.getElementById("search").value.toLowerCase();
    let items = document.getElementsByClassName("job-card");

    for (let i = 0; i < items.length; i++) {
        let text = items[i].innerText.toLowerCase();
        items[i].style.display = text.includes(input) ? "block" : "none";
    }
}

// ===== AUTO REDIRECT =====
function autoRedirect(url, time = 2000) {
    setTimeout(() => {
        window.location = url;
    }, time);
}

// ===== SHOW / HIDE PASSWORD =====
function togglePassword() {
    let field = document.getElementById("password");
    if (field) {
        field.type = (field.type === "password") ? "text" : "password";
    }
}