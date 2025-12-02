<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN">
<html>
  <head>
  <meta http-equiv="content-type" content="text/html; charset=UTF-8">
  <title>Distribuovaná databáza</title>
  </head>
  <body>
<table border="0" cellspacing="0" bordercolor="#FFFFFF" width="900" height="221">
  <tr>
    <td width="200" height="27" align="center" bgcolor="#000080">
    	<font color="#FFFF00"></font>
    </td>
    <td width="700" height="27" bgcolor="#220075">
    	<h1><font color="#FFFF00">Distribuovaná databáza</font></h1>
    </td>
  </tr>
  <tr>
    <td width="200" height="27" align="center" valign="top" bgcolor="#aa0055">  
      <?php 
        if (file_exists("menu.php")) {
            include("menu.php");
        }
      ?>
    </td>
    <td width="800" height="510" valign="top" bgcolor="#FFFFCC">
    	&nbsp;</p>
      <DIV CLASS="dolezite">
        <?php
        // Get menu parameter safely
        $m = isset($_GET["menu"]) ? (int)$_GET["menu"] : 2;
        
        // Map menu to files
        $menu_files = [
            4 => "synchro.php",
            2 => "pridaj-tovar.php",
            3 => "vypis-db.php",
            7 => "pridaj-tovar-ok2.php",
            8 => "vypis-tovar.php",
            11 => "edit-tov-ok.php",
            12 => "edit.php"
        ];
        
        // Include the appropriate file if it exists
        if (isset($menu_files[$m]) && file_exists($menu_files[$m])) {
            include($menu_files[$m]);
        } else {
            // Default: show welcome message
            echo "<h2>Vitajte v systéme správy tovaru</h2>";
            echo "<p>Vyberte si položku z menu.</p>";
            
            // Show which files are missing
            echo "<h3>Dostupné moduly:</h3><ul>";
            foreach ($menu_files as $key => $file) {
                $status = file_exists($file) ? "✓" : "✗";
                echo "<li>$status Menu $key: $file</li>";
            }
            echo "</ul>";
        }
        ?>
      </DIV>
    </td>
  </tr>
</table>
  </body>
</html>