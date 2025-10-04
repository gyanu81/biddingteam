<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>आज का भाव</title>
    <link rel="stylesheet" href="{{ asset('assets/styles/vendor/pickadate/classic.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/styles/vendor/pickadate/classic.date.css') }}">
   

    <style>
        /* Your custom CSS styles */
        body {
            font-family: Arial, sans-serif;
        }

        .container {
            padding: 0px;
        }

        .bg-gray-300 {
            background-color: #e2e8f0;
        }

        .text-center {
            text-align: center;
        }

        .table-responsive {
            overflow-x: auto;
        }

        .table {
            width: 100%;
            margin-bottom: 1rem;
            color: #212529;
            
        }

        .table th,
        .table td {
            padding: 0.75rem;
            vertical-align: top;
            border-top: 1px solid #dee2e6;
        }

        .table-hover tbody tr:hover {
            background-color: rgba(0, 0, 0, 0.075);
        }

        .mb-3 {
            margin-bottom: 1rem;
        }

        #plantItemTable th,
        #plantItemTable td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: center;
            /* Center-align text in table cells */
        }

        #godownItemTable th,
        #godownItemTable td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: center;
            /* Center-align text in table cells */
        }

        .bg-gray-300 th,
        .bg-gray-300 td {
            background-color: #e0e0e0;
            border: 1px solid #ddd;
            /* Add border to all table cells */
            padding: 8px;
        }

        .bg-gray-300 th {
            color: blue;
            /* Set color for table header text */
        }
        .text-end button.print-invoice:hover {
            background-color: blue;
            color: white;
        }
           /* Adjust font size for all views */
           #plantItemTable th,
        #plantItemTable td,
        #godownItemTable th,
        #godownItemTable td {
            font-size: 8px; /* Adjust font size as needed */
        }
        h2 {
    margin: 0;
    padding: 0;
}
        @media print {
        /* Apply styles for print */
        #plantItemTable,
        #godownItemTable {
            page-break-inside: avoid;
        }

        /* Decrease font size for print */
        #plantItemTable th,
        #plantItemTable td,
        #godownItemTable th,
        #godownItemTable td {
            font-size: 4px; /* Adjust font size as needed */
        }
    }

    </style>
    
</head>

<body>
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-body">
                    <div class="tab-content" id="myTabContent">
                        <p class="bg-gray-300 text-center"></p>
                        <div class="d-sm-flex mb-5" data-view="print">
                            <span class="m-auto"></span>
                            <div class="text-end">
                                <button class="btn btn-primary mb-sm-0 mb-3 print-invoice" >Print Rate</button>
                            </div>
                            

                        </div>
                        <div id="print-area">
                            <div class="container">
                                <div class="col-md-12 table-responsive">
                                    <div class="container">
                                        <div class="col-md-12 table-responsive">
                                            <table id="plantItemTable" class="table table-hover mb-3">
                                                <h2 class="bg-gray-300 text-center" style="color: red;">आज का भाव</h2>
                                                <h2 id="lastUpdate" class="bg-yellow-300 text-center" style="background-color: yellow; color: red; font-weight: bold;">
                                                    Last Update: 
                                                </h2>
                                                <h2 class="bg-gray-300 text-center">BASIC RATE</h2>
                                                <thead>
                                                    <tr>
                                                        <th colspan="3" style="background-color: blue; color: white; font-weight: bold;">Pipe</th>
                                                        <th colspan="3" style="background-color: blue; color: white; font-weight: bold;">Structural</th>
                                                        <th colspan="3" style="background-color: blue; color: white; font-weight: bold;">Structural</th>
                                                        <th colspan="3" style="background-color: blue; color: white; font-weight: bold;">TMT</th>
                                                        <th colspan="3" style="background-color: blue; color: white; font-weight: bold;">Other</th>
                                                    </tr>
                                                    <tr>
                                                        <th style="color: yellow; background-color: green;">Items</th>
                                                        <th style="color: yellow; background-color: yellow;">Rate</th>
                                                        <th style="color: white; background-color: green;">Remarks</th>
                                                        <th style="color: yellow; background-color: green;">Items</th>
                                                        <th style="color: yellow; background-color: yellow;">Rate</th>
                                                        <th style="color: white; background-color: green;">Remarks</th>
                                                        <th style="color: yellow; background-color: green;">Items</th>
                                                        <th style="color: yellow; background-color: yellow;">Rate</th>
                                                        <th style="color: white; background-color: green;">Remarks</th>
                                                        <th style="color: yellow; background-color: green;">Items</th>
                                                        <th style="color: yellow; background-color: yellow;">Rate</th>
                                                        <th style="color: white; background-color: green;">Remarks</th>
                                                        <th style="color: yellow; background-color: green;">Items</th>
                                                        <th style="color: yellow; background-color: yellow;">Rate</th>
                                                        <th style="color: white; background-color: green;">Remarks</th>
                                                    </tr>
                                                </thead>
                                                <tbody id="plantItemBody"></tbody>
                                            </table>
                                        </div>
                                    </div>
                                    
                                    <div class="container">
                                        <div class="row">
                                            <h2 class="bg-gray-300 text-center">GODOWN BASIC</h2>
                                            <table id="godownItemTable" class="table table-hover mb-3">
                                                <thead>
                                                    <tr>
                                                        <th style="background-color: lightblue; color: red;">Items</th>
                                                        <th style="background-color: lightblue; color: red;">Rate</th>
                                                        <th style="background-color: lightblue; color: red;">Remarks</th>
                                                        <th style="background-color: lightgreen; color: red;">Items</th>
                                                        <th style="background-color: lightgreen; color: red;">Rate</th>
                                                        <th style="background-color: lightgreen; color: red;">Remarks</th>
                                                        <th style="background-color: lightblue; color: red;">Items</th>
                                                        <th style="background-color: lightblue; color: red;">Rate</th>
                                                        <th style="background-color: lightblue; color: red;">Remarks</th>
                                                    </tr>
                                                </thead>
                                                <tbody id="godownItemBody"></tbody>
                                            </table>
                                        </div>
                                    </div>
                                    
</div>



                 <button id="playSoundButton">Play Sound</button>

                            <div class="d-flex mb-5">
                                <span class="m-auto"></span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
  
    <script src="{{ asset('assets/js/vendor/datatables.min.js') }}"></script>
    <script src="{{asset('assets/js/vendor/pickadate/picker.js')}}"></script>
    <script src="{{asset('assets/js/vendor/pickadate/picker.date.js')}}"></script>
    <script src="{{asset('assets/js/invoice.script.js')}}"></script>
    <script>
        // Add any custom JavaScript here if needed
    </script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).ready(function () {
    let lastUpdateTime = null; // To store the last update time
    let sirenSound = new Audio('{{ asset('upload/product/siren.wav') }}'); // Preload sound

    function fetchLatestRate() {
        $.ajax({
            url: "{{ route('showLatestRateajax') }}",
            method: "GET",
            success: function (data) {
                const currentTime = new Date(data.update_date);
                $('#lastUpdate').text('Last Update: ' + formatDate(currentTime));

                // Play sound only if the update time has changed
                if (!lastUpdateTime || currentTime.getTime() !== lastUpdateTime.getTime()) {
                    playSound(); // Call the sound playing function
                    lastUpdateTime = currentTime; // Update the last update time
                }

                updateTables(data.plant_item);
                updateGodownTable(data.godownItems, data.godownRates, data.godownRemarks);
            },
            error: function (xhr, status, error) {
                console.error('Error fetching data:', error);
            }
        });
    }

    function playSound() {
        // Reset the sound to the start and play
        sirenSound.currentTime = 0; 
        sirenSound.play().catch(function(error) {
            console.error('Failed to play the siren sound:', error);
        });
    }

    function formatDate(date) {
        return date.toLocaleDateString('en-GB') + ' ' + date.toLocaleTimeString('en-GB');
    }

    function updateTables(plantData) {
        $('#plantItemBody').empty();
        const plantItems = JSON.parse(plantData);
        const pipe = [];
        const structural1 = [];
        const structural2 = [];
        const tmt = [];
        const other = [];
        let structuralIndex = 0;

        plantItems.forEach(item => {
            switch (item.category) {
                case 'Pipe': pipe.push(item); break;
                case 'Structural': (structuralIndex++ % 2 === 0) ? structural1.push(item) : structural2.push(item); break;
                case 'TMT': tmt.push(item); break;
                default: other.push(item); break;
            }
        });

        const maxLength = Math.max(pipe.length, structural1.length, structural2.length, tmt.length, other.length);
        for (let i = 0; i < maxLength; i++) {
            $('#plantItemBody').append(`
                <tr>
                    <td>${pipe[i] ? pipe[i].plant_item : ''}</td>
                    <td>${pipe[i] ? pipe[i].rate : ''}</td>
                    <td>${pipe[i] ? pipe[i].remarks : ''}</td>
                    <td>${structural1[i] ? structural1[i].plant_item : ''}</td>
                    <td>${structural1[i] ? structural1[i].rate : ''}</td>
                    <td>${structural1[i] ? structural1[i].remarks : ''}</td>
                    <td>${structural2[i] ? structural2[i].plant_item : ''}</td>
                    <td>${structural2[i] ? structural2[i].rate : ''}</td>
                    <td>${structural2[i] ? structural2[i].remarks : ''}</td>
                    <td>${tmt[i] ? tmt[i].plant_item : ''}</td>
                    <td>${tmt[i] ? tmt[i].rate : ''}</td>
                    <td>${tmt[i] ? tmt[i].remarks : ''}</td>
                    <td>${other[i] ? other[i].plant_item : ''}</td>
                    <td>${other[i] ? other[i].rate : ''}</td>
                    <td>${other[i] ? other[i].remarks : ''}</td>
                </tr>
            `);
        }
    }

    function updateGodownTable(items, rates, remarks) {
        $('#godownItemBody').empty();
        const numItems = Math.max(items.length, rates.length, remarks.length);
        const itemsPerColumn = Math.ceil(numItems / 3);

        for (let i = 0; i < itemsPerColumn; i++) {
            $('#godownItemBody').append(`
                <tr>
                    <td>${items[i]?.item || ''}</td>
                    <td>${items[i]?.rate || ''}</td>
                    <td>${items[i]?.remarks || ''}</td>
                    <td>${items[i + itemsPerColumn]?.item || ''}</td>
                    <td>${items[i + itemsPerColumn]?.rate || ''}</td>
                    <td>${items[i + itemsPerColumn]?.remarks || ''}</td>
                    <td>${items[i + 2 * itemsPerColumn]?.item || ''}</td>
                    <td>${items[i + 2 * itemsPerColumn]?.rate || ''}</td>
                    <td>${items[i + 2 * itemsPerColumn]?.remarks || ''}</td>
                </tr>
            `);
        }
    }

    // Fetch the data initially
    fetchLatestRate();

    // Set an interval to fetch the data every 2 seconds
    setInterval(fetchLatestRate, 2000);
});

document.addEventListener('DOMContentLoaded', function() {
    var lastUpdateElement = document.getElementById('lastUpdate');
    var sirenSound = new Audio('{{ asset('upload/product/siren.wav') }}'); // Ensure siren sound is loaded

    // Function to handle button click and play sound
    document.getElementById('playSoundButton').addEventListener('click', function() {
        // Reset the sound to the start and play
        sirenSound.currentTime = 0; 
        sirenSound.play().catch(function(error) {
            console.error('Failed to play the siren sound:', error);
        });
    });
});
</script>





    <script>
        document.addEventListener("DOMContentLoaded", function() {
            function updateRowNumbers(tbody) {
                var rows = tbody.getElementsByTagName('tr');
                for (var i = 0; i < rows.length; i++) {
                    rows[i].querySelector("th").textContent = i + 1;
                }
            }
        });
    </script>
    <script>
        $(document).ready(function() {
            // Initialize DataTables with custom search box position
            $('#data-table').DataTable({
                "dom": '<"top"lfr>t<"bottom"ip>'
            });
        });
    </script>
  <script>
    setInterval(function() {
        var rateHeader1 = document.getElementById('rateHeader1');
        var rateHeader2 = document.getElementById('rateHeader2');
        var rateHeader3 = document.getElementById('rateHeader3');
        var rateHeader4 = document.getElementById('rateHeader4');
        var rateHeader5 = document.getElementById('rateHeader5');
        rateHeader1.style.color = (rateHeader1.style.color == 'red' ? '' : 'red');
        rateHeader2.style.color = (rateHeader2.style.color == 'red' ? '' : 'red');
        rateHeader3.style.color = (rateHeader3.style.color == 'red' ? '' : 'red');
        rateHeader4.style.color = (rateHeader4.style.color == 'red' ? '' : 'red');
        rateHeader5.style.color = (rateHeader5.style.color == 'red' ? '' : 'red');
    }, 500);
</script>

   
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            // Function to handle printing
            function printInvoice() {
                // Hide the print button
                var printButton = document.querySelector('.print-invoice');
                printButton.style.display = 'none';

                // Print the content of the print-area div
                window.print();

                // Show the print button again after printing is done (optional)
                printButton.style.display = 'block';
            }

            // Add click event listener to the print button
            document.querySelector('.print-invoice').addEventListener('click', printInvoice);
        });
    </script>
   <script>
    setInterval(function() {
        var lastUpdate = document.getElementById('lastUpdate');
        lastUpdate.style.visibility = (lastUpdate.style.visibility == 'hidden' ? '' : 'hidden');
    }, 1000);
</script>

    <script>
    // Get the button element
    var printButton = document.querySelector('.print-invoice');

    // Add event listener for mouseenter event (hover)
    printButton.addEventListener('mouseenter', function() {
        printButton.style.backgroundColor = 'ywllow';
    });

    // Add event listener for mouseleave event (hover out)
    printButton.addEventListener('mouseleave', function() {
        printButton.style.backgroundColor = 'red';
    });
</script>
<audio id="sirenSound" src="{{ asset('upload/product/siren.wav') }}"></audio>

<script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.17.4/xlsx.full.min.js"></script>
<!-- JavaScript Section -->



</body>

</html>
