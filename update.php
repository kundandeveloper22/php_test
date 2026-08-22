<?php
session_start();
include "db.php";
if($_SERVER['REQUEST_METHOD']==='POST'){
    $name=$_POST['pname'];
    $price=$_POST['pprice'];

    $sql=$conn->prepare("update product set pprice=? where pname=?");
    $sql->bind_param("ds",$price,$name);
    if($sql->execute()){
        header("Location:home.php");
    }
}
?>
<!doctype html>
<html lang="en" data-bs-theme="dark">
    <head>
        <title>Update</title>
        <!-- Required meta tags -->
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1" />

        <!-- Bootstrap CSS v5.3.8 -->
        <link
            href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
            rel="stylesheet"
            integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB"
            crossorigin="anonymous"
        />
    </head>

    <body>
        <header>
            <!-- place navbar here -->
        </header>
        <main>
            <center>
                <h3>Update Product!</h3>
                <div
                    class="container col-5 rounded p-3"
                >
                    <form method="POST">
                         <div class="mb-3">
                            <label for="" class="form-label">Name</label>
                            <input
                                type="text"
                                class="form-control"
                                name="pname"
                                id=""
                                aria-describedby="helpId"
                                placeholder=""
                            />
                         </div>
                          <div class="mb-3">
                            <label for="" class="form-label">Price</label>
                            <input
                                type="decimal"
                                class="form-control"
                                name="pprice"
                                id=""
                                aria-describedby="helpId"
                                placeholder=""
                            />
                         </div>
                         <button
                            type="submit"
                            class="btn btn-primary"
                         >
                            Submit
                         </button>
                         
                    </form>
                </div>
                
            </center>
        </main>
        <footer>
            <!-- place footer here -->
        </footer>
        <!-- Bootstrap JavaScript Bundle (includes Popper) -->
        <script
            src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
            integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
            crossorigin="anonymous"
        ></script>
    </body>
</html>
