<?php

namespace Extead\UAParser;

/**
 * Class UAParser
 * @package Extead\UAParser
 */
class UAParser
{
    const LIBVERSION = Rules::VERSION;
    const _EMPTY = '';
    const UNKNOWN = '?';
    const FUNC_TYPE = 'function';
    const UNDEF_TYPE = 'undefined';
    const OBJ_TYPE = 'object';
    const STR_TYPE = 'string';
    const MAJOR = 'major'; // deprecated
    const MODEL = 'model';
    const NAME = 'name';
    const TYPE = 'type';
    const VENDOR = 'vendor';
    const VERSION = 'version';
    const ARCHITECTURE = 'architecture';
    const CONSOLE = 'console';
    const MOBILE = 'mobile';
    const TABLET = 'tablet';
    const SMARTTV = 'smarttv';
    const WEARABLE = 'wearable';
    const EMBEDDED = 'embedded';

    private $ua;
    private $rgxmap;
    private $mapper;
    private $util;

    public function __construct($uastring = null, $extensions = null)
    {
        $this->mapper = new Mapper();
        $this->util = new Util();
        $this->rgxmap = Rules::all();

        if (is_array($uastring) || is_object($uastring)) {
            $extensions = $uastring;
            $uastring = null;
        }
        if ($extensions) {
            $this->rgxmap = $this->util->extend($this->rgxmap, (array) $extensions);
        }
        if ($uastring === null && isset($_SERVER['HTTP_USER_AGENT'])) {
            $uastring = $_SERVER['HTTP_USER_AGENT'];
        }
        $this->setUA($uastring);
    }

    /**
     * @return array
     */
    public function getBrowser()
    {
        $browser = ['name' => null, 'version' => null];
        $this->mapper->rgx($browser, $this->ua, $this->rgxmap['browser']);
        $browser['major'] = $this->util->major($browser['version']);
        return $browser;
    }

    /**
     * @return array
     */
    public function getCPU()
    {
        $cpu = ['architecture' => null];
        $this->mapper->rgx($cpu, $this->ua, $this->rgxmap['cpu']);
        return $cpu;
    }

    /**
     * @return array
     */
    public function getDevice()
    {
        $device = ['vendor' => null, 'model' => null, 'type' => null];
        $this->mapper->rgx($device, $this->ua, $this->rgxmap['device']);
        return $device;
    }

    /**
     * @return array
     */
    public function getEngine()
    {
        $engine = ['name' => null, 'version' => null];
        $this->mapper->rgx($engine, $this->ua, $this->rgxmap['engine']);
        return $engine;
    }

    /**
     * @return array
     */
    public function getOS()
    {
        $os = ['name' => null, 'version' => null];
        $this->mapper->rgx($os, $this->ua, $this->rgxmap['os']);
        return $os;
    }

    /**
     * @return array
     */
    public function getResult()
    {
        return [
            'ua' => $this->getUA(),
            'browser' => $this->getBrowser(),
            'engine' => $this->getEngine(),
            'os' => $this->getOS(),
            'device' => $this->getDevice(),
            'cpu' => $this->getCPU()
        ];
    }

    /**
     * @return null|string
     */
    public function getUA()
    {
        return $this->ua;
    }

    /**
     * @param $ua
     * @return $this
     */
    public function setUA($ua)
    {
        if (is_string($ua) && strlen($ua) > Rules::MAX_LENGTH) {
            $ua = substr(ltrim($ua), 0, Rules::MAX_LENGTH);
        }
        $this->ua = $ua;
        return $this;
    }
}
