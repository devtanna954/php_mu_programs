<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
        $month_number = date('n');

        echo "Using If... else : ";
        if($month_number==1)
        {
            echo "January";
        }
        else if($month_number==2)
        {
            echo "February";
        }
        else if($month_number==3)
        {
            echo "March";
        }
        else if($month_number==4)
        {
            echo "April";
        }
        else if($month_number==5)
        {
            echo "MAy";
        }
        else if($month_number==6)
        {
            echo "Jun";
        }
        else if($month_number==7)
        {
            echo "July";
        }
        else if($month_number==8)
        {
            echo "August";
        }
        else if($month_number==9)
        {
            echo "September";
        }
        else if($month_number==10)
        {
            echo "October";
        }
        else if($month_number==11)
        {
            echo "November";
        }
        else if($month_number==12)
        {
            echo "December";
        }
        else
        {
            echo "Invalid month";
        }

        echo "<br> using Switch case : ";
        switch($month_number)
        {
            case 1:
                echo "January";
                break;

            case 2:
                echo "February";
                break;
            
            case 3:
                echo "March";
                break;

            case 4:
                echo "April";
                break;

            case 5:
                echo "May";
                break;

            case 6:
                echo "Jun";
                break;

            case 7:
                echo "July";
                break;

            case 8:
                echo "August";
                break;

            case 9:
                echo "September";
                break;

            case 10:
                echo "October";
                break;

            case 11:
                echo "November";
                break;

            case 12:
                echo "December";
                break;

            default:
                echo "Invalid month";
                break;
            }
    ?>
</body>
</html>