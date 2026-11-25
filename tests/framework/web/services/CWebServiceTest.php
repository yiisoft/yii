<?php

Yii::import('system.web.services.CWebService');

class CWebServiceTest extends CTestCase
{
	public function setUp()
	{
		if(!extension_loaded('dom'))
			$this->markTestSkipped('DOM extension is required.');
	}

	public function providerMethodName()
	{
		return array(
			// SOAP 1.1
			array('<?xml version="1.0"?><soap:Envelope xmlns:soap="http://schemas.xmlsoap.org/soap/envelope/" xmlns:ns1="urn:x"><soap:Body><ns1:getContacts/></soap:Body></soap:Envelope>','getContacts'),
			// operation in the default namespace
			array('<soap:Envelope xmlns:soap="http://schemas.xmlsoap.org/soap/envelope/"><soap:Body><getContacts xmlns="urn:x"/></soap:Body></soap:Envelope>','getContacts'),
			// formatted, with a header
			array("<soap:Envelope xmlns:soap=\"http://schemas.xmlsoap.org/soap/envelope/\" xmlns:ns1=\"urn:x\">\n\t<soap:Header>\n\t\t<ns1:AuthHeader><token>x</token></ns1:AuthHeader>\n\t</soap:Header>\n\t<soap:Body>\n\t\t<ns1:getContacts/>\n\t</soap:Body>\n</soap:Envelope>",'getContacts'),
			// SOAP 1.2
			array('<env:Envelope xmlns:env="http://www.w3.org/2003/05/soap-envelope"><env:Body><m:getContacts xmlns:m="urn:x"/></env:Body></env:Envelope>','getContacts'),
			// no request
			array('',''),
		);
	}

	/**
	 * @dataProvider providerMethodName
	 */
	public function testExtractMethodName($request,$methodName)
	{
		$service=new CWebServiceTestService('CWebServiceTestProvider','','');
		$this->assertSame($methodName,$service->extractMethodNamePublic($request));
	}

	public function providerWrapper()
	{
		return array(
			array('CSoapObjectWrapper'),
			array('CDocumentSoapObjectWrapper'),
		);
	}

	/**
	 * @dataProvider providerWrapper
	 */
	public function testWrapperCallsAllowedMethod($class)
	{
		$provider=new CWebServiceTestProvider();
		$wrapper=new $class($provider,array('getContacts'));
		$wrapper->getContacts();
		$this->assertSame(array('getContacts'),$provider->calls);
	}

	/**
	 * @dataProvider providerWrapper
	 * @expectedException CException
	 */
	public function testWrapperRejectsOtherMethod($class)
	{
		$wrapper=new $class(new CWebServiceTestProvider(),array('getContacts'));
		$wrapper->getSecure();
	}

	/**
	 * @dataProvider providerWrapper
	 * @expectedException CException
	 */
	public function testWrapperRejectsOtherCase($class)
	{
		$wrapper=new $class(new CWebServiceTestProvider(),array('GETCONTACTS'));
		$wrapper->getContacts();
	}

	public function providerAllowedMethods()
	{
		return array(
			array('getSecure',array('getSecure','CWebServiceTestAuthHeader')),
			// clients may send a header with every call
			array('getContacts',array('getContacts','CWebServiceTestAuthHeader')),
		);
	}

	/**
	 * @dataProvider providerAllowedMethods
	 */
	public function testAllowedMethods($methodName,$allowedMethods)
	{
		$service=new CWebServiceTestService('CWebServiceTestProvider','','');
		$service->methodName=$methodName;
		$this->assertSame($allowedMethods,$service->getAllowedMethodsPublic(new CWebServiceTestProvider()));
	}
}

class CWebServiceTestService extends CWebService
{
	public $methodName;

	public function getMethodName()
	{
		return $this->methodName;
	}

	public function getAllowedMethodsPublic($provider)
	{
		return $this->getAllowedMethods($provider);
	}

	public function extractMethodNamePublic($request)
	{
		return $this->extractMethodName($request);
	}
}

class CWebServiceTestProvider
{
	public $calls=array();

	/**
	 * @param string $filter
	 * @return array
	 * @soap
	 */
	public function getContacts($filter=null)
	{
		$this->calls[]='getContacts';
	}

	/**
	 * @param string $filter
	 * @return array
	 * @header CWebServiceTestAuthHeader
	 * @soap
	 */
	public function getSecure($filter=null)
	{
		$this->calls[]='getSecure';
	}

	public function CWebServiceTestAuthHeader($header)
	{
		$this->calls[]='CWebServiceTestAuthHeader';
	}
}
