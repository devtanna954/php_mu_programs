<?php
    $name = "Dev Tanna";
    $stream = "MCA (MU)";
    $Roll_no = 92500584055;
    $batch = "2025-2027";
    $mobile = 9499790286;
    $Dob = "11-03-2005";
    $gr_no = 140162;
    $blood_group = "O+";
    $nation = "India";
?>
<html>
    <head>    
        <title>Student Id</title>
        <style>
            table{
                text-align: center;
            }
            th{
                padding: 10px;
            }
            td{
                padding: 10px;
            }
        </style>
    </head>
    <body>

        <table border="1">
            <tr>   
                <td colspan=2><?php echo $name; ?></td>
            </tr>
            <tr>
                <th>Stream &nbsp :</th>    
                <td><?php echo $stream; ?></td>
            </tr>
            <tr>
                <th>Roll No. &nbsp :</th>    
                <td><?php echo $Roll_no; ?></td>
            </tr>
            <tr>
                <th>Batch &nbsp :</th>    
                <td><?php echo $batch; ?></td>
            </tr>
            <tr>
                <th>Mobile &nbsp :</th>    
                <td><?php echo $mobile; ?></td>
            </tr>
            <tr>
                <th>DOB &nbsp :</th>    
                <td><?php echo $Dob; ?></td>
            </tr>
            <tr>
                <th>Gr No. &nbsp :</th>    
                <td><?php echo $gr_no; ?></td>
            </tr>
            <tr>
                <th>Blood Group &nbsp :</th>    
                <td><?php echo $blood_group; ?></td>
            </tr>
            <tr>
                <th>Nation &nbsp :</th>    
                <td><?php echo $nation; ?></td>
            </tr>
        </table>
    </body>
</html>
