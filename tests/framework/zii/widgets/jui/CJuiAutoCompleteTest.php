<?php
/**
 * CJuiAutoCompleteTest
 */
class CJuiAutoCompleteTest extends CTestCase
{
	public function testSourceEncoding()
	{
		$expected = "'source':['js\\x3Aalert\\x281\\x29',{'label':'js\\x3Aalert\\x282\\x29','value':'x'}]";

		$out=$this->getWidgetScript(array('source'=>array('js:alert(1)',array('label'=>'js:alert(2)','value'=>'x'))));
		$this->assertTrue(mb_strpos($out,$expected, 0, Yii::app()->charset)!==false, "Unexpected JavaScript (entries): ".$out);

		$expected = "'source':function(request,response) { /* callback */ }";

		$out=$this->getWidgetScript(array('source'=>new CJavaScriptExpression('function(request,response) { /* callback */ }')));
		$this->assertTrue(mb_strpos($out,$expected, 0, Yii::app()->charset)!==false, "Unexpected JavaScript (wrap): ".$out);

		$out=$this->getWidgetScript(array('source'=>'js:function(request,response) { /* callback */ }'));
		$this->assertTrue(mb_strpos($out,$expected, 0, Yii::app()->charset)!==false, "Unexpected JavaScript (js:): ".$out);
	}

	public function testCallbackEncoding()
	{
		$expected = "'select':function() { /* callback */ }";

		$out=$this->getWidgetScript(array('options'=>array('select'=>'js:function() { /* callback */ }')));
		$this->assertTrue(mb_strpos($out,$expected, 0, Yii::app()->charset)!==false, "Unexpected JavaScript (js:): ".$out);
	}

	private function getWidgetScript($properties)
	{
		Yii::import('zii.widgets.jui.CJuiAutoComplete');
		Yii::app()->clientScript->scripts = array();
		ob_start();
		$widget = new CJuiAutoComplete(null);
		$widget->name = 'test';
		foreach($properties as $name=>$value)
			$widget->$name = $value;
		$widget->init();
		$widget->run();
		$out = '';
		Yii::app()->clientScript->render($out);
		ob_end_clean();
		return $out;
	}
}
