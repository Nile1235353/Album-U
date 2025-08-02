<html>
    <head>
        <title>Photo Album</title>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
        <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
        <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>
        <link rel="stylesheet" href="../css/layout.css">
    </head>
    <body>
    <nav class="navbar navbar-inverse" style="background-color:#302644;">
        <div class="container-fluid">
            <div class="navbar-header">
            <button type="button" class="navbar-toggle" data-toggle="collapse" data-target="#myNavbar">
                <span class="icon-bar"></span>
                <span class="icon-bar"></span>
                <span class="icon-bar"></span>                        
            </button>
            <a class="navbar-brand" href="/">Photo Album</a>
            </div>
            <div class="collapse navbar-collapse" id="myNavbar">
            <ul class="nav navbar-nav">
                <li class="active"><a href="/">Home</a></li>
                <li class="dropdown">
                <a class="dropdown-toggle" data-toggle="dropdown" href="Album.php">Album<span class="caret"></span></a>
                <ul class="dropdown-menu">
                    <li><a href="/create">Input Order</a></li>
                    <li><a href="/album">Album</a></li>
                    <li><a href="view_all_image.php">View All Image</a></li>
                </ul>
                </li>
                <li><a href="view_all_image.php">View All Image</a></li>
                <li><a href="employee.php">Employee</a></li>
                <li><a href="customer.php">Customers</a></li>
            </ul>
            <ul class="nav navbar-nav navbar-right">
                <li><a href="#"><span class="glyphicon glyphicon-user"></span> Sign Up</a></li>
                <li><a href="#"><span class="glyphicon glyphicon-log-in"></span> Login</a></li>
            </ul>
            </div>
        </div>
    </nav>
    <div class="container">
        <div class="panel panel-default">

            @yield('content')

            <div class="panel-footer">
                <ul class="pager">
                    <li class="previous"><a href="index.php">Home</a></li>
                    <li class="next"><a href="view_all_image.php">All Images</a></li>
                </ul>
            </div>
        </div>
    </div>
    </body>
</html>