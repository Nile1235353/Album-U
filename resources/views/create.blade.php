@extends('layout')

@section('content')

            <div class="panel-heading">
                <p>
                    <a href="/album">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-skip-backward" viewBox="0 0 16 16">
                            <path d="M.5 3.5A.5.5 0 0 1 1 4v3.248l6.267-3.636c.52-.302 1.233.043 1.233.696v2.94l6.267-3.636c.52-.302 1.233.043 1.233.696v7.384c0 .653-.713.998-1.233.696L8.5 8.752v2.94c0 .653-.713.998-1.233.696L1 8.752V12a.5.5 0 0 1-1 0V4a.5.5 0 0 1 .5-.5m7 1.133L1.696 8 7.5 11.367zm7.5 0L9.196 8 15 11.367z"/>
                        </svg>
                        back
                    </a>
                    Image Upload Form
                </p>
            </div>
            <div class="panel-body mt-6">
                <form action="#" method="post">
                    <h1 class="text-danger">
                        
                    </h1>
                    <p>
                        Customer Name:
                        <input type="text" name="name" id="name" placeholder="Enter New Employee Name ! " class="form-control">
                        <p class="text-danger">
                            
                        </p>
                    </p>
                    <p>
                        Customer Phone:
                        <input type="text" name="phone" id="phone" placeholder="Enter Phone ! " class="form-control">
                        <p class="text-danger">
                            
                        </p>
                    </p>
                    <p>
                        Job Date:
                        <input type="date" name="date" id="date" placeholder="Choose Your Start Date ! " class="form-control">
                        <p class="text-danger">
                            
                        </p>
                    </p>
                    <p>
                        Employee:
                        <select name="employee" id="employee" class="form-control" value="employee">
                            <option selected="" value="default">Choose Employee Name....</option>
                                
                        </select>
                        <p class="text-danger">
                            
                        </p>
                    </p>
                    <p>
                        <input type="submit" name="btn_Save" class="btn btn-info">
                    </p>
                </form>
            </div>


@endsection