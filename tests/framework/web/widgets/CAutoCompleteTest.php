<?php
/**
 * CAutoCompleteTest
 */
class CAutoCompleteTest extends CTestCase
{
	public function testCallbackEncoding()
	{
		$expected = "'highlight':function() { /* callback */ }";

		$out=$this->getWidgetScript('js:function() { /* callback */ }');
		$this->assertTrue(mb_strpos($out,$expected, 0, Yii::app()->charset)!==false, "Unexpected JavaScript (js:): ".$out);

		$out=$this->getWidgetScript('function() { /* callback */ }');
		$this->assertTrue(mb_strpos($out,$expected, 0, Yii::app()->charset)!==false, "Unexpected JavaScript (w/o js:): ".$out);

		$out=$this->getWidgetScript(new CJavaScriptExpression('function() { /* callback */ }'));
		$this->assertTrue(mb_strpos($out,$expected, 0, Yii::app()->charset)!==false, "Unexpected JavaScript (wrap): ".$out);
	}

	public function testDataEncoding()
	{
		$expected = "legacyautocomplete(['js\\x3Aalert\\x281\\x29']";

		$out=$this->getWidgetScript('function() { /* callback */ }', array('js:alert(1)'));
		$this->assertTrue(mb_strpos($out,$expected, 0, Yii::app()->charset)!==false, "Unexpected JavaScript (data): ".$out);
	}

	private function getWidgetScript($callback, $data = array(1, 2, 3))
	{
		Yii::app()->clientScript->scripts = array();
		ob_start();
		$widget = new CAutoComplete(null);
		$widget->name = 'test';
		$widget->highlight = $callback;
		$widget->data = $data;
		$widget->init();
		$widget->run();
		$out = '';
		Yii::app()->clientScript->render($out);
		ob_end_clean();
		return $out;
	}
}
