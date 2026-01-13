<?php
global $path_to_root;

$page_security = 'SA_PRODUCT_VARIATIONS';
$path_to_root = "../..";
include_once($path_to_root . "/includes/session.inc");
add_access_extensions();
set_ext_domain('modules/asset_register');

$js = "";
if ($use_date_picker)
        $js .= get_js_date_picker();
include_once "$path_to_root/includes/ui.inc";
/* Copilot suggested, but other modules don't include
include_once "$path_to_root/includes/db/connect_db.inc";
*/
$path = "./src/Ksfraser/Woocommerce/";
$cpathglob = $path . "/controllers/*.php";
$vpathglob = $path . "/views/*/*.php";

page(_("Available Screens"));


// Function to scan the controllers directory
function getControllers() {
	global $cpathglob;
    $controllerFiles = glob( $cpathglob );
    $controllers = [];

    foreach ($controllerFiles as $file) {
        $name = basename($file, ".php");
        $controllers[$name] = [];
        
        // Extract methods dynamically from each controller
        require_once $file;
        if (class_exists($name)) {
            $methods = get_class_methods($name);
            foreach ($methods as $method) {
                $controllers[$name][] = $method;
            }
        }
    }

    return $controllers;
}

// Function to scan the views directory
function getViews() {
	global $vpathglob;
    $viewFiles = glob( $vpathglob );
    $views = [];

    foreach ($viewFiles as $file) {
        $category = basename(dirname($file)); // Get subfolder name
        if (!isset($views[$category])) {
            $views[$category] = [];
        }
        $views[$category][] = basename($file);
    }

    return $views;
}


/* //////
function label_cells($label, $value, $params="", $params2="", $id=null)
{
        if ($label != null)
                echo "<td $params>$label</td>\n";
        label_cell($value, $params2, $id);
}

function label_row($label, $value, $params="", $params2="", $leftfill=0, $id=null)
{
        echo "<tr>";
        if ($params == "")
        {
                echo "<td class='label'>$label</td>";
                $label = null;
        }
        label_cells($label, $value, $params, $params2, $id);
        if ($leftfill!=0)
                echo "<td colspan=$leftfill></td>";
        echo "</tr>\n";
}

///////
*/

// Get available controllers and views
$controllers = getControllers();
$views = getViews();

// Display controllers and their methods
start_table(TABLESTYLE, "width=80%");
table_header(array(_("Controller"), _("Available Methods")));

foreach ($controllers as $controller => $methods) {
    foreach ($methods as $method) {
	//label_row($label, $value, $params="", $params2="", $leftfill=0, $id=null)
        label_row($controller, $method, "<a href='/{$controller}/{$method}'>Go</a>");
    }
}

end_table();

// Display views
start_table(TABLESTYLE, "width=80%");
table_header(array(_("Category"), _("View Files"), _("URL")));

foreach ($views as $category => $files) {
    foreach ($files as $file) {
        label_row($category, $file, "<a href='/views/{$category}/{$file}'>View</a>");
        label_row($file, "<a href='./src/Ksfraser/Woocommerce/views/{$category}/{$file}'>View $category</a>");
    }
}

end_table();
end_page();
?>
