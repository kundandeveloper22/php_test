<?php
session_start();
include "db.php";

$result=$conn->query("select * from product");

?>
<!doctype html>
<html lang="en" data-bs-theme="dark">
    <head>
        <title>Home</title>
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
            <!-- place navbar here --><nav
                class="navbar navbar-expand-sm navbar-dark bg-primary"
            >
                <a class="navbar-brand" href="#">Hello <?php echo $_SESSION['username']?></a>
                <button
                    class="navbar-toggler d-lg-none"
                    type="button"
                    data-bs-toggle="collapse"
                    data-bs-target="#collapsibleNavId"
                    aria-controls="collapsibleNavId"
                    aria-expanded="false"
                    aria-label="Toggle navigation"
                ></button>
                <div class="collapse navbar-collapse" id="collapsibleNavId">
                    <ul class="navbar-nav me-auto mt-2 mt-lg-0">
                        <li class="nav-item">
                            <a class="nav-link active" href="insert.php" aria-current="page"
                                >Add Product <span class="visually-hidden">(current)</span></a
                            >
                        </li>
                    </ul>
                    <form class="d-flex my-2 my-lg-0">
                        <button class="btn btn-outline-success my-2 my-sm-0" type="submit">
                            <a href="logout.php">
                            Logout</a>
                        </button>
                    </form>
                </div>
            </nav>
            
        </header>
        <main><center>
            <h4>Product Dashboard!</h4>
            <div
                class="table-responsive col-8"
            >
                <table
                    class="table table-primary"
                >
                    <thead>
                        <tr>
                            <th scope="col">PID</th>
                            <th scope="col">PNAME</th>
                            <th scope="col">DESCRIPTION</th>
                            <th scope="col">PRICE</th>
                            <th scope="col">QUANTITY</th>
                            <th scope="col">EDIT</th>
                            <th scope="col">DELETE</th>
                        </tr>
                    </thead>
                    <tbody><?php
                        while($row=$result->fetch_assoc()) { ?>
                        <tr class="">
                            <td scope="row"><?php echo $row['pid']?></td>
                            <td><?php echo $row['pname']?></td>
                            <td><?php echo $row['description']?></td>
                            <td><?php echo $row['pprice']?></td>
                            <td><?php echo $row['pquantity']?></td>
                            <td><a href="update.php">UPDATE</td>
                            <td><a href="delete.php">DELETE</td>
                        </tr>
                        <?php }?>
                    </tbody>
                </table>
            </div></center>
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
