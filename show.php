<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <table border="1" cellpadding="5">
        <thead>
            <th>Id</th>
            <th>Name</th>
            <th>Email</th>
            <th>Textarea</th>
            <th>Delete</th>
        </thead>
        <tbody>
            <?php 
            $conn = mysqli_connect("localhost","root","","php2.o");
            $sel = "select *from shoestbl";
            $sr = 1;
            $query = mysqli_query($conn, $sel);
          while ($data=mysqli_fetch_array($query,MYSQLI_BOTH))
            {
                ?>
                <tr>
                <td><?php echo $sr++ ?></td>
                <td><?php echo $data['1'] ?></td>
                <td><?php echo $data['2'] ?></td>
                <td><?php echo $data['3'] ?></td>
                <td><a href="delete.php?id=<?php echo $data['id'] ?>">Delete</a></td>
                </tr>
          
<?php
}
     ?>
        </tbody>
    </table>
</body>
</html>