// Machine Sections

// Mapping button texts to placeholder image URLs
        const images = {
            "CNC Turning": "./assets/images/milling.jpg",
            "Grinding": "./assets/images/grinding.jpg",
            "VMC Roughing": "./assets/images/vmc.jpg",
            "Milling": "./assets/images/milling.jpg",
            "Drilling": "./assets/images/drilling.jpg",
            "Cutting": "./assets/images/cutting.jpg"
        };

        // Get all the buttons and the image element
        const buttons = document.querySelectorAll('.capability-button');
        const displayImage = document.getElementById('display-image');

        // Add a click event listener to each button
        buttons.forEach(button => {
            button.addEventListener('click', () => {
                // Remove the 'active-button' class from all buttons
                buttons.forEach(btn => btn.classList.remove('active-button'));
                
                // Add the 'active-button' class to the clicked button
                button.classList.add('active-button');

                // Get the text from the clicked button
                const buttonText = button.textContent.trim();
                
                // Find the corresponding image URL
                const imageUrl = images[buttonText];
                
                // Change the source of the image
                if (imageUrl) {
                    displayImage.src = imageUrl;
                    displayImage.alt = `${buttonText} Machine`;
                }
            });
        });