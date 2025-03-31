<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>airline forms</title>
    <link rel="stylesheet" href="css/style.css" />

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

</head>

<style>
    body {
        font-family: Arial, sans-serif;
    }

    select {
        border: none;
        /* Remove border */
        outline: none;
        /* Remove outline */
        /* appearance: none; */
        /* Remove default arrow (for some browsers) */
        background: none;
        /* Remove background */
        font-size: 16px;
        /* Adjust font size */
        /* padding: 2px; */
        /* Adjust padding */
        cursor: pointer;
        font-weight: 700;
        /* color:yellow ; */
        /* Add pointer cursor */
        /* margin-left: ; */
    }

    /* .container {
            max-width: 400px;
            margin: 20px auto;
            padding: 20px;
            border: 1px solid #ccc;
            border-radius: 10px;
        } */


    /* .date-container {
            display: flex;
            gap: 10px;
        } */
</style>


<body>


    <div class="bg">
        <div class="container g-0">
            <div class="row">
                <div class="form-bg">

                    <!-- navbar -->
                    <div class="col-12">
                        <ul class="nav">
                            <li class="nav-item dropdown">


                                <select id="tripType" onchange="toggleReturnDate()" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">
                                    <option value="roundtrip">Round Trip</option>
                                    <option value="oneway">One Way</option>

                                </select>

                            </li>
                            <!-- <sel class="nav-item dropdown">
                                <a class="nav-link dropdown-toggle " id="tripType" onchange="toggleReturnDate()" data-bs-toggle="dropdown">Round Trip
                                </a>
                                <ul class="dropdown-menu">
                                    <li>
                                        <option class="dropdown-item " value="roundtrip">Round trip</option>
                                    </li>
                                    <hr>
                                    <li>
                                        <option class="dropdown-item" value="oneway">One Way</option>
                                    </li>

                                </ul>
                            </sel> -->

                            <!--                             
                            <select id="tripType" onchange="toggleReturnDate()">
                                <option value="oneway">One Way</option>
                                <option value="roundtrip">Round Trip</option>
                            </select> -->


                            <li class="nav-item dropdown">
                                <a class="nav-link text-decoration-none dropdown-toggle" data-bs-toggle="dropdown" role="button" aria-expanded="false">Traveler 1
                                </a>
                                <ul class="dropdown-menu ">
                                    <li><a class="dropdown-item">Adult <button type="button" class=" btn-outline-secondary ms-5 "> - </button> <b> 1 </b> <button type="button" class=" btn-outline-secondary  "> + </button></a></li>
                                    <hr>
                                    <li><a class="dropdown-item">Child <span> (2 - 11)</span> <button type="button" class=" btn-outline-secondary ms-4 "> - </button> <b> 0 </b> <button type="button" class="btn-outline-secondary"> + </button></a></li>
                                    <hr>
                                    <li><a class="dropdown-item">infant <span>(on lap)</span> <button type="button" class=" btn-outline-secondary ms-4 "> - </button> <b> 0 </b> <button type="button" class="btn-outline-secondary"> + </button></a></li>
                                    <hr>
                                    <li><a class="dropdown-item">infant <span>(on seat)</span> <button type="btn" class=" btn-outline-secondary    ms-3 "> - </button> <b> 0 </b> <button type="button" class="btn-outline-secondary"> + </button></a></li>
                                    <button class="btn btn-danger ms-3 mt-2">Reset All</button>
                                    <button class="btn btn-primary  ms-5  mt-2">Done</button>

                                </ul>
                            </li>
                            <li class="nav-item dropdown">
                                <!-- <a class="nav-link dropdown-toggle" data-bs-toggle="dropdown" href="#" role="button" aria-expanded="false">
                                    Economy </a> -->
                                <select class="nav-link dropdown-toggle" data-bs-toggle="dropdown" role="button" aria-expanded="false">
                                    <option class="dropdown-item">Economy</option>

                                    <option class="dropdown-item">Premium economy</option>

                                    <option class="dropdown-item">Business</option>

                                    <option class="dropdown-item">First</option>
                                </select>
                                </section>
                            </li>

                        </ul>
                    </div>


                    <!-- navbar end -->

                    <div class="col-10 col-md-3">


                        <div class="input-group">
                            <span class="input-group-text"><i class="fa-solid fa-location-dot"></i></span>
                            <input type="text" placeholder="Leaving From" class="form-control py-3" required="please neter here">
                        </div>
                    </div>

                    <div class=" col-10 col-md-3">
                        <div class="input-group">
                            <span class="input-group-text"><i class="fa-solid fa-location-dot"></i></span>
                            <input type="text" placeholder="Where To?" class="form-control py-3" required="please enter here">
                        </div>
                    </div>

                    <div class=" col-10 col-md-3">

                        <input type="date" value="<?php echo date("Y-m-d"); ?>" class="form-control py-3" id="departureDate" required>

                    </div>
                    <div class=" col-10 col-md-3">

                        <input type="date" value="<?php echo date("Y-m-d", strtotime("+1 day")); ?>" class="form-control py-3  dateInput" id="returnDate" required>

                        <button type="submit" class="btn  btn-danger  ms-5  mt-2 py-2  btn-lg">Search Flights</button>

                    </div>


                </div>
            </div>

        </div>
    </div>





    <!-- <div class="container"> -->
    <!-- <label for="tripType">Trip Type:</label>
        <select id="tripType" onchange="toggleReturnDate()">
            <option value="oneway">One Way</option>
            <option value="roundtrip">Round Trip</option>
        </select> -->

    <!-- <div class="date-container">
            <input type="date" id="departureDate">
            <input type="date" id="returnDate">
        </div>
    </div> -->




    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <script src="js/index.js"></script>



    <script>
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


        //         let today = new Date();
        //   let year = today.getFullYear();
        //   let month = String(today.getMonth() + 1).padStart(2, '0'); // Month is 0-based, so add 1
        //   let day = String(today.getDate()).padStart(2, '0'); // Add leading zero if day is single digit

        //   let currentDate = year + '-' + month + '-' + day;
        //   document.getElementById('dateInput').value = currentDate;

        document.getElementById('dateInput').addEventListener('change', function() {
            var selectedDate = this.value;
            document.getElementById('selectedDate').innerText = 'Selected Date: ' + selectedDate;
        });
    </script>


</body>

</html>