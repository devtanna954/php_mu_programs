<?php
echo "<table border='1' cellpadding='5' cellspacing='0'>";

// Header row
echo "<tr>";
echo "<th>Time</th><th>MON</th><th>TUE</th><th>WED</th><th>THU</th><th>FRI</th>";
echo "</tr>";

// Timetable rows
echo "<tr>";
echo "<td>09:15 to 10:45</td><td>RDBMS(BM)</td><td>JAVA(KP)</td><td>JAVA(KP)</td><td>OS LAB(RJ) MB403</td><td>MOOC</td>";
echo "</tr>";

echo "<tr>";
echo "<td>10:45 to 12:15</td><td>RDBMS LAB(BM) LAB17</td><td>DS LAB(NF) LAB17</td><td>PHP LAB(AMG) LAB17</td><td>RDBMS LAB(BM) LAB17</td><td>PHP LAB(AMG) LAB17</td>";
echo "</tr>";

echo "<tr>";
echo "<td>12:15 to 01:15</td><td colspan='5' style='color:red; font-weight:bold;'>Lunch Break</td>";
echo "</tr>";

echo "<tr>";
echo "<td>01:15 to 02:45</td><td>OS(RJ)</td><td>RDBMS(BM)</td><td>OS(RJ)</td><td>OS(RJ)</td><td>DS LAB(NF) LAB17</td>";
echo "</tr>";

echo "<tr>";
echo "<td>02:45 to 04:15</td><td>LIB</td><td>DS(SP)</td><td>JAVA LAB(KP) LAB18</td><td>JAVA LAB(KP) LAB18</td><td>DS(SP)</td>";
echo "</tr>";

echo "</table>";
?>
