const footer = document.querySelector('#footer'); //This gets the footer element from the html and using its ID of "footer"

window.addEventListener('load', function () { //This tells it that when the page is loaded to run this function
    document.head.insertAdjacentHTML('beforeend',  //This is adding the footer.css to the footer so it is styled how I want it. This allows us not to need to add it to each pages header.
        '<link rel="stylesheet" href="/vinylsonline/css/footer.css" />');
    
        footer.className = 'site-footer'; // This is applying a CSS class to the footer so the styles are correct

        //This part below is the html structure for the footer that I wish and with the ' it allows us to contain everything we wish to put into the footer
    footer.innerHTML = ` 
    <p><h1>Vinyl's Online &copy;</h1></p>
    
           <div class="social-icons">
            <a href="https://www.facebook.com" class="btn facebook" target="_blank" rel="noopener">
                <i class="fab fa-facebook-f"></i>
            </a>
            <a href="https://www.instagram.com" class="btn insta" target="_blank" rel="noopener">
                <i class="fab fa-instagram"></i>
            </a>
            <a href="https://www.twitter.com" class="btn twitter" target="_blank" rel="noopener">
                <i class="fab fa-twitter"></i>
            </a>
            <a href="https://www.youtube.com/" class="btn youtube" target="_blank" rel="noopener">
                <i class="fab fa-youtube"></i>
            </a>
            <a href="https://www.google.com/maps" class="btn gglemaps" target="_blank" rel="noopener">
                <i class="fab fa-google"></i>
            </a>
        </div>
   
    `;
});