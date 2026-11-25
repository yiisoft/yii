<?php

class CJuiSliderInputTestModel extends CFormModel
{
	public $min;
	public $max;
}

/**
 * CJuiSliderInputTest
 */
class CJuiSliderInputTest extends CTestCase
{
	public function testValueEncoding()
	{
		$expected = "'value':37";

		$out=$this->getWidgetScript(array('name'=>'rate','value'=>37));
		$this->assertTrue(mb_strpos($out,$expected, 0, Yii::app()->charset)!==false, "Unexpected JavaScript (integer): ".$out);

		$model=new CJuiSliderInputTestModel();
		$model->min='js:alert(1)';
		$model->max='js:alert(2)';

		$expected = "'value':'js\\x3Aalert\\x281\\x29'";

		$out=$this->getWidgetScript(array('model'=>$model,'attribute'=>'min'));
		$this->assertTrue(mb_strpos($out,$expected, 0, Yii::app()->charset)!==false, "Unexpected JavaScript (attribute): ".$out);

		$expected = "'values':['js\\x3Aalert\\x281\\x29','js\\x3Aalert\\x282\\x29']";

		$out=$this->getWidgetScript(array('model'=>$model,'attribute'=>'min','maxAttribute'=>'max','options'=>array('range'=>true)));
		$this->assertTrue(mb_strpos($out,$expected, 0, Yii::app()->charset)!==false, "Unexpected JavaScript (range): ".$out);
	}

	private function getWidgetScript($properties)
	{
		Yii::import('zii.widgets.jui.CJuiSliderInput');
		Yii::app()->clientScript->scripts = array();
		ob_start();
		$widget = new CJuiSliderInput(null);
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
