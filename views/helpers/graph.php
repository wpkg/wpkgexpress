<?php
class GraphHelper extends AppHelper {
	var $_defaults = array(
		'style' => 'same',
		'dir' => 'TB',
		'models' => array('Host', 'Profile', 'Package')
	);
	
	/*
		$options
			- 'style' = GraphViz rank to use
			- 'dir' = GraphViz rankdir to use
			- 'models' sub-array = model names to graph. If just one model is given, then no edges will be displayed.
	*/
	function makeGraph($options) {
		$options = array_merge($this->_defaults, $options);
		$single = null;

		foreach ($options['models'] as $k => $model) {
			if (is_int($model)) {
				if (!$single)
					$single = array('model' => ucwords($k), 'id' => $model);
				$model = $k;
			}
			if (in_array($model, $this->_defaults['models'])) {
				if (App::import('Model', ucwords($model)))
					${$model} = new {$model}();
				else
					return false;
			} else
				return false;
		}
		
		if (isset($Package))
			$Package->unbindModel(array('hasMany' => array('PackageAction', 'PackageCheck')));
		
		if ($single) {
			$
		}
		
		
		$data = "digraph G {" . PHP_EOL;
		$data .= "	rank=\"{$options['style']}\";" . PHP_EOL;
		$data .= "	rankdir=\"{$options['dir']}\";" . PHP_EOL;
		$data .= "	node [fontname=\"Helvetica Bold\",fontsize=8];" . PHP_EOL;
		$data .= "	edge [arrowsize=0.65];" . PHP_EOL . PHP_EOL;
		
		
		
		$data .= "}";
		
		$map = `dot -Tcmapx graph.dot`;
		$map = preg_replace("#<ma(.*)>#", " ", $map);
		$map = str_replace("</map>", "", $map);

		$html  = "<map name=\"graph\">{$map}</map>".
				 "<img usemap=\"#graph\" src=\"graph-image.php\" border=\"0\">";
		$this->output($html);
	}
}
?>