// Set the date we're counting down to: December 28, 2025 at 11:00 AM
const weddingDate = new Date("Dec 28, 2025 11:00:00").getTime();

// Update the count down every 1 second
const countdownInterval = setInterval(function() {
    
    // Get today's date and time
    const now = new Date().getTime();

    // Find the distance between now and the count down date
    const distance = weddingDate - now;

    // Time calculations for days, hours, minutes, and seconds
    const days = Math.floor(distance / (1000 * 60 * 60 * 24));
    const hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
    const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));

    // Display the result in the element with the ID 'countdown'
    const countdownElement = document.getElementById("countdown");
    
    if (countdownElement) {
        countdownElement.innerHTML = days + " Days, " + hours + " Hours, " + minutes + " Minutes ";
    }

    // If the count down is finished, display a message
    if (distance < 0) {
        clearInterval(countdownInterval);
        if (countdownElement) {
            countdownElement.innerHTML = "The Day is Here! Time to Celebrate!";
        }
    }
}, 1000);


