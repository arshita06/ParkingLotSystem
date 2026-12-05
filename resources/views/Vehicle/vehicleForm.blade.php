
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Vehicle Form</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <form action="{{ route('vehicle')}}" method="POST">
        @csrf
        <div class="container mt-5">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-primary text-white d flex justify-content-between align-items-center">
                    <h4 class="mb-0">Vehicle Form</h4>

                </div>
                <div class="card-body">

                    <div style="margin-bottom: 15px;">
                        <label for="vehicleNumber">Vehicle Number</label>
                        <input class="form-control" style="margin-top: 6px" type="text" id="vehicleNumber" name="vehicleNumber" placeholder="Eg.PB049988...">
                    </div>
                    <div>
                        <label for="vehicletype">Vehicle</label>
                        <select id="vehicletype" class="form-select">
                            <option value="car">Select Vehicle</option>
                            <option value="car">car</option>
                            <option value="bike">Bike</option>
                            <option value="SUV">SUV</option>
                            <option value="truck">Truck</option>
                        </select>
                    </div>
                    <div style="margin-bottom: 15px;">
                        <label for="entryTime">Entry Time</label>
                        <input class="form-control" style="margin-top: 6px" type="time" name="entryTime" id="entryTime" placeholder="eg. 12xxxxx" autofocus>
                    </div>
                    <div style="margin-bottom: 15px;">
                        <label for="entryTime">Exit Time</label>
                        <input class="form-control" style="margin-top: 6px" type="time" name="entryTime" id="entryTime" placeholder="eg. 12xxxxx">
                    </div>

                    <div>
                        <button type="submit" style="margin-top: 15px;" class="btn btn-primary">
                            Submit
                        </button>
                    </div>


                </div>
            </div>
        </div> 
    </form>
</body> 
</html>          
            