<?php

class CJuiDatePickerTestModel extends CFormModel
{
	public $date;
}

/**
 * CJuiDatePickerTest
 */
class CJuiDatePickerTest extends CTestCase
{
	public function testDefaultDateEncoding()
	{
		$expected = "'defaultDate':'js\\x3Aalert\\x281\\x29'";

		$out=$this->getWidgetScript(array('name'=>'date','value'=>'js:alert(1)','flat'=>true));
		$this->assertTrue(mb_strpos($out,$expected, 0, Yii::app()->charset)!==false, "Unexpected JavaScript (value): ".$out);

		$model=new CJuiDatePickerTestModel();
		$model->date='js:alert(1)';

		$out=$this->getWidgetScript(array('model'=>$model,'attribute'=>'date','flat'=>true));
		$this->assertTrue(mb_strpos($out,$expected, 0, Yii::app()->charset)!==false, "Unexpected JavaScript (attribute): ".$out);
	}

	public function testCallbackEncoding()
	{
		$expected = "'onSelect':function() { /* callback */ }";

		$out=$this->getWidgetScript(array('name'=>'date','options'=>array('onSelect'=>'js:function() { /* callback */ }')));
		$this->assertTrue(mb_strpos($out,$expected, 0, Yii::app()->charset)!==false, "Unexpected JavaScript (js:): ".$out);
	}

	private function getWidgetScript($properties)
	{
		Yii::import('zii.widgets.jui.CJuiDatePicker');
		Yii::app()->clientScript->scripts = array();
		ob_start();
		$widget = new CJuiDatePicker(null);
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
