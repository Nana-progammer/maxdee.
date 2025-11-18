/* --- Image Scaling Fix --- */
.hero-image img, 
.product-image img {
    /* 1. Make sure the image is never wider than its container */
    max-width: 100%; 
    
    /* 2. Make the image take up the full height of the container */
    height: 100%; 
    
    /* 3. Keep the image's aspect ratio and cover the container area, cropping if necessary */
    object-fit: cover; 
    
    /* 4. Ensure there are no strange spaces below inline images */
    display: block; 
    
    /* Match the container's rounded corners */
    border-radius: 8px; 
}

/* Optional but Recommended: Make the hero image container's height fixed */
/* This is crucial for controlling the main banner image size */
.hero-image {
    width: 45%; 
    /* Set a specific, controlled height (adjust this value as needed) */
    height: 400px; 
    background-color: rgba(255, 255, 255, 0.2); 
    border-radius: 10px;
}

/* Ensure product image containers have a fixed height for consistent cards */
.product-image {
    width: 100%;
    /* Set a specific, consistent height for all product images */
    height: 250px; 
    background-color: var(--pink); 
    border-radius: 8px;
    margin-bottom: 15px;
}