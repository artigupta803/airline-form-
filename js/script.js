{/* <script> */}
        function toggleReturnDate() {
            let tripType = document.getElementById("tripType").value;
            let returnDate = document.getElementById("returnDate");

            if (tripType === "oneway") {
                returnDate.style.display = "none"; // Hide return date
            } else {
                returnDate.style.display = "block"; // Show return date
            }
        }

        // Call function initially to set default state
        toggleReturnDate();
    // </script>