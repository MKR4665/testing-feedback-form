<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
</head>
<style>
    *{
        margin: 0%;
        padding: 0%;
        box-sizing: border-box;
    }
    body{
        background-color: #dee5ec;
    }
    .container-fluid{
        max-width: 90%;
        margin: auto;
        height: auto;
    }
        /* Button loader */



/* Spin animation */
@keyframes spin {
    to {
        transform: rotate(360deg);
    }
}



/* ================= RESPONSIVE DESIGN ================= */

/* Default Desktop */
.hero-section{
    width: 75%;
}


/* Tablet */
@media (max-width: 992px){

    .hero-section{
        width: 90%;
    }

    h2{
        font-size: 1.5rem;
    }

    .hero-section1{
        padding: 20px !important;
    }

}


/* Mobile */
@media (max-width: 576px){

    /* Navbar */
    nav h3{
        font-size: 1rem;
    }

    nav img{
        width: 45px !important;
    }

    /* Main Section */
    .hero-section{
        width: 100%;
        padding: 5px;
    }

    .hero-section1{
        padding: 15px !important;
    }

    h2{
        font-size: 1.2rem;
    }

    h3{
        /* display: none; */
        font-size: 1rem;
    }

    label{
        font-size: 0.9rem;
    }

    input{
        font-size: 0.9rem;
        padding: 8px;
    }

    /* Radio Button */
    .form-check-inline{
        flex-direction: column;
        gap: 10px !important;
        align-items: flex-start;
    }

    /* Submit Button Full Width */
    #submitBtn{
        width: 100%;
        margin-top: 15px;
    }

    /* Modal */
    .modal-dialog{
        margin: 10px;
    }

}


</style>
<body>


<nav style="background-color: #141c5e; box-shadow: 0 8px 8px rgba(0,0,0,0.4);" class="navbar navbar-dark fixed-top z-100 ">
  <div class="container-fluid d-flex justify-content-start py-1 text-white gap-3">
    <img style="width: 60px; background-color: #dee5ec; border-radius: 10px;" src="./logo.png" alt="logo">
   <h3 class="text-center">MINDMANTHAN SOFTWARE SOLUTIONS</h3>
    
  </div>
</nav>

