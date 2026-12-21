<?php

declare(strict_types=1);

namespace Extead\UAParser;

// Generated from UAParser.js by ua-parser-php-tools/import.mjs. See LICENSE and NOTICE.
final class Rules
{
    public const VERSION = '2.0.11';
    public const MAX_LENGTH = 500;
    public const BRANDS = ['Chrome' => 'Google Chrome', 'Edge' => 'Microsoft Edge', 'Edge WebView2' => 'Microsoft Edge WebView2', 'Chrome WebView' => 'Android WebView', 'Chrome Headless' => 'HeadlessChrome', 'Huawei Browser' => 'HuaweiBrowser', 'MIUI Browser' => 'Miui Browser', 'Opera Mobi' => 'OperaMobile', 'Yandex' => 'YaBrowser'];
    public const FORM_FACTORS = ['embedded' => 'Automotive', 'mobile' => 'Mobile', 'tablet' => ['Tablet', 'EInk'], 'smarttv' => 'TV', 'wearable' => 'Watch', 'xr' => ['VR', 'XR'], '?' => ['Desktop', 'Unknown'], '*' => null];
    public const AI_ASSISTANTS = ['novaact', 'claude-user', 'cohere-ai', 'duckassistbot', 'gemini-deep-research', 'mistralai-user', 'chatgpt-user', 'perplexity-user'];
    public const AI_CRAWLERS = ['ai2bot', 'amazonbot', 'anthropic-ai', 'claudebot', 'claude-searchbot', 'claude-web', 'applebot', 'applebot-extended', 'atlassian-bot', 'bravebot', 'bytespider', 'tiktokspider', 'cloudflare-autorag', 'cohere-training-data-crawler', 'ccbot', 'coveobot', 'dataforseobot', 'deepseekbot', 'diffbot', 'google-extended', 'google-notebooklm', 'googleother', 'googleother-image', 'googleother-video', 'google-cloudvertexbot', 'imagesiftbot', 'petalbot', 'pangubot', 'huggingface-bot', 'kangaroo bot', 'firecrawlagent', 'facebookbot', 'meta-externalagent', 'meta-webindexer', 'kimibot', 'gptbot', 'oai-searchbot', 'perplexitybot', 'replicate-bot', 'runpod-bot', 'sbintuitionsbot', 'semrushbot-ocob', 'semrushbot-swa', 'timpibot', 'together-bot', 'velenpublicwebcrawler', 'v0bot', 'omgili', 'omgilibot', 'webzio-extended', 'xai-bot', 'youbot', 'chatglm-spider'];
    public const DEFAULTS = [
        'browser' => [
            [
                '~\\b(?:crmo|crios)\\/([\\w\\.]+)~i',
            ], ['version', ['name', 'Mobile Chrome']],
            [
                '~webview.+edge\\/([\\w\\.]+)~i',
            ], ['version', ['name', 'Edge WebView'], ['type', 'inapp']],
            [
                '~edg(?:e|ios|a)?\\/([\\w\\.]+)~i',
            ], ['version', ['name', 'Edge']],
            [
                '~(opera mini)\\/([-\\w\\.]+)~i',
                '~(opera [mobiletab]{3,6})\\b.+version\\/([-\\w\\.]+)~i',
                '~(opera)(?:.+version\\/|[\\/ ]+)([\\w\\.]+)~i',
            ], ['name', 'version'],
            [
                '~opios[\\/ ]+([\\w\\.]+)~i',
            ], ['version', ['name', 'Opera Mini']],
            [
                '~\\bop(?:rg)?x\\/([\\w\\.]+)~i',
            ], ['version', ['name', 'Opera GX']],
            [
                '~\\bopr\\/([\\w\\.]+)~i',
            ], ['version', ['name', 'Opera']],
            [
                '~\\bb[ai]*d(?:uhd|[ub]*[aekoprswx]{5,6})[\\/ ]?([\\w\\.]+)~i',
            ], ['version', ['name', 'Baidu']],
            [
                '~\\b(?:mxbrowser|mxios|myie2)\\/?([-\\w\\.]*)\\b~i',
            ], ['version', ['name', 'Maxthon']],
            [
                '~(kindle)\\/([\\w\\.]+)~i',
                '~(lunascape|maxthon|netfront|jasmine|blazer|sleipnir)[\\/ ]?([\\w\\.]*)~i',
                '~(avant|iemobile|slim(?:browser|boat|jet))[\\/ ]?([\\d\\.]*)~i',
                '~(?:ms|\\()(ie) ([\\w\\.]+)~i',
                '~(atlas|bertina|flock|rockmelt|midori|epiphany|silk|skyfire|bolt|iron|vivaldi|iridium|phantomjs|bowser|qupzilla|falkon|rekonq|puffin|whale(?!.+naver)|qqbrowserlite|duckduckgo|klar|helio|(?=comodo_)?dragon|otter|dooble|(?:hi|lg |ovi|qute)browser|palemoon)\\/v?([-\\w\\.]+)~i',
                '~(brave)(?: chrome)?\\/([\\d\\.]+)~i',
                '~(aloha|heytap|ovi|115|surf|qwant)browser\\/([\\d\\.]+)~i',
                '~(qwant)(?:ios|mobile)\\/([\\d\\.]+)~i',
                '~(ecosia|weibo)(?:__| \\w+@)([\\d\\.]+)~i',
            ], ['name', 'version'],
            [
                '~quark(?:pc)?\\/([-\\w\\.]+)~i',
            ], ['version', ['name', 'Quark']],
            [
                '~\\bddg\\/([\\w\\.]+)~i',
            ], ['version', ['name', 'DuckDuckGo']],
            [
                '~(?:\\buc? ?browser|(?:juc.+)ucweb| ucpc|\\bucmobile)[\\/ ]?([\\w\\.]+)~i',
            ], ['version', ['name', 'UCBrowser']],
            [
                '~microm.+\\bqbcore\\/([\\w\\.]+)~i',
                '~\\bqbcore\\/([\\w\\.]+).+microm~i',
                '~micromessenger\\/([\\w\\.]+)~i',
            ], ['version', ['name', 'WeChat']],
            [
                '~konqueror\\/([\\w\\.]+)~i',
            ], ['version', ['name', 'Konqueror']],
            [
                '~trident.+rv[: ]([\\w\\.]{1,9})\\b.+like gecko~i',
            ], ['version', ['name', 'IE']],
            [
                '~ya(?:search)?browser\\/([\\w\\.]+)~i',
            ], ['version', ['name', 'Yandex']],
            [
                '~slbrowser\\/([\\w\\.]+)~i',
            ], ['version', ['name', 'Smart Lenovo Browser']],
            [
                '~(av(?:ast|g|ira))\\/([\\w\\.]+)~i',
            ], [['name', '~(.+)~', '$1 Secure Browser'], 'version'],
            [
                '~norton\\/([\\w\\.]+)~i',
            ], ['version', ['name', 'Norton Private Browser']],
            [
                '~\\bfocus\\/([\\w\\.]+)~i',
            ], ['version', ['name', 'Firefox Focus']],
            [
                '~ mms\\/([\\w\\.]+)$~i',
            ], ['version', ['name', 'Opera Neon']],
            [
                '~ opt\\/([\\w\\.]+)$~i',
            ], ['version', ['name', 'Opera Touch']],
            [
                '~coc_coc\\w+\\/([\\w\\.]+)~i',
            ], ['version', ['name', 'Coc Coc']],
            [
                '~dolfin\\/([\\w\\.]+)~i',
            ], ['version', ['name', 'Dolphin']],
            [
                '~coast\\/([\\w\\.]+)~i',
            ], ['version', ['name', 'Opera Coast']],
            [
                '~miuibrowser\\/([\\w\\.]+)~i',
            ], ['version', ['name', 'MIUI Browser']],
            [
                '~fxios\\/([\\w\\.-]+)~i',
            ], ['version', ['name', 'Mobile Firefox']],
            [
                '~\\bqihoobrowser\\/?([\\w\\.]*)~i',
            ], ['version', ['name', '360']],
            [
                '~\\b(qq)\\/([\\w\\.]+)~i',
            ], [['name', '~(.+)~', '$1Browser'], 'version'],
            [
                '~(oculus|sailfish|huawei|vivo|pico)browser\\/([\\w\\.]+)~i',
            ], [['name', '~(.+)~', '$1 Browser'], 'version'],
            [
                '~ HBPC\\/([\\w\\.]+)~',
            ], ['version', ['name', 'Huawei Browser']],
            [
                '~samsungbrowser\\/([\\w\\.]+)~i',
            ], ['version', ['name', 'Samsung Internet']],
            [
                '~metasr[\\/ ]?([\\d\\.]+)~i',
            ], ['version', ['name', 'Sogou Explorer']],
            [
                '~(sogou)mo\\w+\\/([\\d\\.]+)~i',
            ], [['name', 'Sogou Mobile'], 'version'],
            [
                '~(electron)\\/([\\w\\.]+) safari~i',
                '~(tesla)(?: qtcarbrowser|\\/(20\\d\\d\\.[-\\w\\.]+))~i',
                '~m?(qqbrowser|2345(?=browser|chrome|explorer))\\w*[\\/ ]?v?([\\w\\.]+)~i',
            ], ['name', 'version'],
            [
                '~(lbbrowser|luakit|rekonq|steam(?= (clie|tenf|gameo)))~i',
            ], ['name'],
            [
                '~version\\/([\\d\\.]+) .+ (brave)$~i',
                '~ome\\/([\\w\\.]+).+(iron(?= saf)|360(?=[es]e$))~i',
            ], ['version', 'name'],
            [
                '~((?:fban\\/fbios|fb_iab\\/fb4a)(?!.+fbav)|;fbav\\/([\\w\\.]+);)~i',
            ], [['name', 'Facebook'], 'version', ['type', 'inapp']],
            [
                '~(^chatgpt|instagram|kakao(?:talk|story)|klarna|snapchat)[\\/ ]([-\\w\\.]+)~i',
                '~(naver)\\([^)]*?\\b(\\d+\\.[\\w\\.]+)~i',
                '~(daum)apps[\\/ ]([\\w\\.]+)~i',
                '~safari (line)\\/([\\w\\.]+)~i',
                '~\\b(line)\\/([\\w\\.]+)\\/iab~i',
                '~(alipay)client\\/([\\w\\.]+)~i',
                '~(twitter)(?:and| f.+e\\/([\\w\\.]+))~i',
                '~(bing)(?:web|sapphire)\\/([\\w\\.]+)~i',
            ], ['name', 'version', ['type', 'inapp']],
            [
                '~\\bwa(?:4a|ios)[\\/ ]([\\w\\.]+)~i',
            ], ['version', ['name', 'WhatsApp'], ['type', 'inapp']],
            [
                '~\\bgsa\\/([\\w\\.]+) .*safari\\/~i',
            ], ['version', ['name', 'GSA'], ['type', 'inapp']],
            [
                '~(?:musical_ly|trill)(?:.+app_?version\\/|_)([\\w\\.]+)~i',
            ], ['version', ['name', 'TikTok'], ['type', 'inapp']],
            [
                '~\\[(linkedin)app\\]~i',
            ], ['name', ['type', 'inapp']],
            [
                '~(zalo(?:app)?)[\\/\\sa-z]*([\\w\\.-]+)~i',
            ], [['name', '~(.+)~', 'Zalo'], 'version', ['type', 'inapp']],
            [
                '~(chromium)[\\/ ]([-\\w\\.]+)~i',
            ], ['name', 'version'],
            [
                '~ome-(lighthouse)$~i',
            ], ['name', ['type', 'fetcher']],
            [
                '~headlesschrome(?:\\/([\\w\\.]+)| )~i',
            ], ['version', ['name', 'Chrome Headless']],
            [
                '~(lightpanda)\\/([\\w\\.]+)~i',
            ], ['name', 'version'],
            [
                '~wv\\).+chrome\\/([\\w\\.]+).+edgw\\/~i',
            ], ['version', ['name', 'Edge WebView2'], ['type', 'inapp']],
            [
                '~; wv\\).+(chrome)\\/([\\w\\.]+)~i',
            ], [['name', 'Chrome WebView'], 'version', ['type', 'inapp']],
            [
                '~droid.+ version\\/([\\w\\.]+)\\b.+(?:mobile safari|safari)~i',
            ], ['version', ['name', 'Android Browser']],
            [
                '~chrome\\/([\\w\\.]+) mobile~i',
            ], ['version', ['name', 'Mobile Chrome']],
            [
                '~(chrome|omniweb|arora|[tizenoka]{5} ?browser)\\/v?([\\w\\.]+)~i',
            ], ['name', 'version'],
            [
                '~version\\/([\\w\\.\\,]+) .*mobile(?:\\/\\w+ | ?)safari~i',
            ], ['version', ['name', 'Mobile Safari']],
            [
                '~iphone .*mobile(?:\\/\\w+ | ?)safari~i',
            ], [['name', 'Mobile Safari']],
            [
                '~version\\/([\\w\\.\\,]+) .*(safari)~i',
            ], ['version', 'name'],
            [
                '~webkit.+?(mobile ?safari|safari)(\\/[\\w\\.]+)~i',
            ], ['name', ['version', '1']],
            [
                '~(webkit|khtml)\\/([\\w\\.]+)~i',
            ], ['name', 'version'],
            [
                '~(?:mobile|tablet);.*(firefox)\\/([\\w\\.-]+)~i',
            ], [['name', 'Mobile Firefox'], 'version'],
            [
                '~(navigator|netscape\\d?)\\/([-\\w\\.]+)~i',
            ], [['name', 'Netscape'], 'version'],
            [
                '~(wolvic|librewolf)\\/([\\w\\.]+)~i',
            ], ['name', 'version'],
            [
                '~mobile vr; rv:([\\w\\.]+)\\).+firefox~i',
            ], ['version', ['name', 'Firefox Reality']],
            [
                '~ekiohf.+(flow)\\/([\\w\\.]+)~i',
                '~(swiftfox)~i',
                '~(icedragon|iceweasel|camino|chimera|fennec|maemo browser|minimo|conkeror)[\\/ ]?([\\w\\.\\+]+)~i',
                '~(seamonkey|k-meleon|icecat|iceape|firebird|phoenix|basilisk|waterfox)\\/([-\\w\\.]+)$~i',
                '~(firefox)\\/([\\w\\.]+)~i',
                '~(mozilla)\\/([\\w\\.]+(?= .+rv\\:.+gecko\\/\\d+)|[0-4][\\w\\.]+(?!.+compatible))~i',
                '~(amaya|dillo|doris|icab|ladybird|lynx|mosaic|netsurf|obigo|polaris|w3m|(?:go|ice|up)[\\. ]?browser)[-\\/ ]?v?([\\w\\.]+)~i',
                '~\\b(links) \\(([\\w\\.]+)~i',
            ], ['name', ['version', '~_~', '.']],
            [
                '~(cobalt)\\/([\\w\\.]+)~i',
            ], ['name', ['version', '~[^\\d\\.]+.~', '']],
        ],
        'cpu' => [
            [
                '~\\b((amd|x|x86[-_]?|wow|win)64)\\b~i',
            ], [['architecture', 'amd64']],
            [
                '~(ia32(?=;))~i',
                '~\\b((i[346]|x)86)(pc)?\\b~i',
            ], [['architecture', 'ia32']],
            [
                '~\\b(aarch64|arm(v?[89]e?l?|_?64))\\b~i',
            ], [['architecture', 'arm64']],
            [
                '~\\b(arm(v[67])?ht?n?[fl]p?)\\b~i',
            ], [['architecture', 'armhf']],
            [
                '~( (ce|mobile); ppc;|\\/[\\w\\.]+arm\\b)~i',
            ], [['architecture', 'arm']],
            [
                '~ sun4\\w[;\\)]~i',
            ], [['architecture', 'sparc']],
            [
                '~\\b(avr32|ia64(?=;)|68k(?=\\))|\\barm(?=v([1-7]|[5-7]1)l?|;|eabi)|(irix|mips|sparc)(64)?\\b|pa-risc)~i',
                '~((ppc|powerpc)(64)?)( mac|;|\\))~i',
                '~(?:osf1|[freopnt]{3,4}bsd) (alpha)~i',
            ], [['architecture', '~ower~', '', Transform::Lower]],
            [
                '~mc680.0~i',
            ], [['architecture', '68k']],
            [
                '~winnt.+\\[axp~i',
            ], [['architecture', 'alpha']],
        ],
        'device' => [
            [
                '~\\b(sch-i[89]0\\d|shw-m380s|sm-[ptx]\\w{2,4}|gt-[pn]\\d{2,4}|sgh-t8[56]9|nexus 10)~i',
            ], ['model', ['vendor', 'Samsung'], ['type', 'tablet']],
            [
                '~\\b((?:s[cgp]h|gt|sm)-(?![lr])\\w+|sc[g-]?[\\d]+a?|galaxy nexus)~i',
                '~samsung[- ]((?!sm-[lr]|browser)[-\\w]+)~i',
                '~sec-(sgh\\w+)~i',
            ], ['model', ['vendor', 'Samsung'], ['type', 'mobile']],
            [
                '~(?:\\/|\\()(ip(?:hone|od)[\\w, ]*)[\\/\\);]~i',
            ], ['model', ['vendor', 'Apple'], ['type', 'mobile']],
            [
                '~\\b(?:ios|apple\\w+)\\/.+[\\(\\/](ipad)~i',
                '~\\b(ipad)[\\d,]*[;\\] ].+(mac |i(pad)?)os~i',
            ], ['model', ['vendor', 'Apple'], ['type', 'tablet']],
            [
                '~(macintosh);~i',
            ], ['model', ['vendor', 'Apple']],
            [
                '~\\b(sh-?[altvz]?\\d\\d[a-ekm]?)~i',
            ], ['model', ['vendor', 'Sharp'], ['type', 'mobile']],
            [
                '~\\b((?:brt|eln|hey2?|gdi|jdn)-a?[lnw]09|(?:ag[rm]3?|jdn2|kob2)-a?[lw]0[09]hn)(?: bui|\\)|;)~i',
            ], ['model', ['vendor', 'Honor'], ['type', 'tablet']],
            [
                '~honor([-\\w ]+)[;\\)]~i',
            ], ['model', ['vendor', 'Honor'], ['type', 'mobile']],
            [
                '~\\b((?:ag[rs][2356]?k?|bah[234]?|bg[2o]|bt[kv]|cmr|cpn|db[ry]2?|jdn2|got|kob2?k?|mon|pce|scm|sht?|[tw]gr|vrd)-[ad]?[lw][0125][09]b?|605hw|bg2-u03|(?:gem|fdr|m2|ple|t1)-[7a]0[1-4][lu]|t1-a2[13][lw]|mediapad[\\w\\. ]*(?= bui|\\)))\\b(?!.+d\\/s)~i',
            ], ['model', ['vendor', 'Huawei'], ['type', 'tablet']],
            [
                '~(?:huawei) ?([-\\w ]+)[;\\)]~i',
                '~\\b(nexus 6p|\\w{2,4}e?-[atu]?[ln][\\dx][\\dc][adnt]?)\\b(?!.+d\\/s)~i',
            ], ['model', ['vendor', 'Huawei'], ['type', 'mobile']],
            [
                '~oid[^\\)]+; (2[\\dbc]{4}(182|283|rp\\w{2})[cgl]|m2105k81a?c)(?: bui|\\))~i',
                '~\\b(?:xiao)?((?:red)?mi[-_ ]?pad[-\\w ]*)(?: bui|\\))~i',
            ], [['model', '~_~', ' '], ['vendor', 'Xiaomi'], ['type', 'tablet']],
            [
                '~\\b; (\\w+) build\\/hm\\1~i',
                '~\\b(hm[-_ ]?note?[_ ]?(?:\\d\\w)?) bui~i',
                '~oid[^\\)]+; (redmi[\\-_ ]?(?:note|k)?[\\w_ ]+|m?[12]\\d[01]\\d\\w{3,6}|poco[\\w ]+|(shark )?\\w{3}-[ah]0|qin ?[1-3](s\\+|ultra| pro)?)( bui|; wv|\\))~i',
                '~\\b(mi[-_ ]?(?:a\\d|one|one[_ ]plus|note|max|cc)?[_ ]?(?:\\d{0,2}\\w?)[_ ]?(?:plus|se|lite|pro)?( 5g|lte)?)(?: bui|\\))~i',
                '~; ([\\w ]+) miui\\/v?\\d~i',
            ], [['model', '~_~', ' '], ['vendor', 'Xiaomi'], ['type', 'mobile']],
            [
                '~droid.+; (cph2[3-6]\\d[13579]|((gm|hd)19|(ac|be|in|kb)20|(d[en]|eb|le|mt)21|ne22)[0-2]\\d|p[g-l]\\w[1m]10)\\b~i',
                '~(?:one)?(?:plus)? (a\\d0\\d\\d)(?: b|\\))~i',
            ], ['model', ['vendor', 'OnePlus'], ['type', 'mobile']],
            [
                '~; (\\w+) bui.+ oppo~i',
                '~\\b(cph[12]\\d{3}|p(?:af|c[al]|d\\w|e[ar]|f\\w)[mt]\\d0|x9007|a101op)\\b~i',
            ], ['model', ['vendor', 'OPPO'], ['type', 'mobile']],
            [
                '~\\b(opd2(\\d{3}a?))(?: bui|\\))~i',
            ], ['model', ['vendor', Transform::Map, ['OnePlus' => ['203', '304', '403', '404', '413', '415'], '*' => 'OPPO']], ['type', 'tablet']],
            [
                '~(vivo (5r?|6|8l?|go|one|s|x[il]?[2-4]?)[\\w\\+ ]*)(?: bui|\\))~i',
            ], ['model', ['vendor', 'BLU'], ['type', 'mobile']],
            [
                '~; vivo (\\w+)(?: bui|\\))~i',
                '~\\b(v[12]\\d{3}\\w?[at])(?: bui|;)~i',
            ], ['model', ['vendor', 'Vivo'], ['type', 'mobile']],
            [
                '~\\b(rmx[1-3]\\d{3})(?: bui|;|\\))~i',
            ], ['model', ['vendor', 'Realme'], ['type', 'mobile']],
            [
                '~(ideatab[-\\w ]+|602lv|d-42a|a101lv|a2109a|a3500-hv|s[56]000|pb-6505[my]|tb-?x?\\d{3,4}(?:f[cu]|xu|[av])|yt\\d?-[jx]?\\d+[lfmx])( bui|;|\\)|\\/)~i',
                '~lenovo ?(b[68]0[08]0-?[hf]?|tab(?:[-\\w ]+?)|tb[\\w-]{6,7})( bui|;|\\)|\\/)~i',
            ], ['model', ['vendor', 'Lenovo'], ['type', 'tablet']],
            [
                '~lenovo[-_ ]?([-\\w ]+?)(?: bui|\\)|\\/)~i',
            ], ['model', ['vendor', 'Lenovo'], ['type', 'mobile']],
            [
                '~\\b(milestone|droid(?:[2-4x]| (?:bionic|x2|pro|razr))?:?( 4g)?)\\b[\\w ]+build\\/~i',
                '~\\bmot(?:orola)?[- ]([\\w\\s]+)(\\)| bui)~i',
                '~((?:moto(?! 360)[-\\w\\(\\) ]+|xt\\d{3,4}[cgkosw\\+]?[-\\d]*|nexus 6)(?= bui|\\)))~i',
            ], ['model', ['vendor', 'Motorola'], ['type', 'mobile']],
            [
                '~\\b(mz60\\d|xoom[2 ]{0,2}) build\\/~i',
            ], ['model', ['vendor', 'Motorola'], ['type', 'tablet']],
            [
                '~\\b(?:lg)?([vl]k\\-?\\d{3}) bui| 3\\.[-\\w; ]{10}lg?-([06cv9]{3,4})~i',
            ], ['model', ['vendor', 'LG'], ['type', 'tablet']],
            [
                '~(lm(?:-?f100[nv]?|-[\\w\\.]+)(?= bui|\\))|nexus [45])~i',
                '~\\blg[-e;\\/ ]+(?!.*(?:browser|netcast|android tv|watch|webos))(\\w+)~i',
                '~\\blg-?([\\d\\w]+) bui~i',
            ], ['model', ['vendor', 'LG'], ['type', 'mobile']],
            [
                '~(nokia) (t[12][01])~i',
            ], ['vendor', 'model', ['type', 'tablet']],
            [
                '~(?:maemo|nokia).*(n900|lumia \\d+|rm-\\d+)~i',
                '~nokia[-_ ]?(([-\\w\\. ]*?))( bui|\\)|;|\\/)~i',
            ], [['model', '~_~', ' '], ['type', 'mobile'], ['vendor', 'Nokia']],
            [
                '~(pixel (c|tablet))\\b~i',
            ], ['model', ['vendor', 'Google'], ['type', 'tablet']],
            [
                '~droid.+;(?: google)? (g(01[13]a|020[aem]|025[jn]|1b60|1f8f|2ybb|4s1m|576d|5nz6|8hhn|8vou|a02099|c15s|d1yq|e2ae|ec77|gh2x|kv4x|p4bc|pj41|r83y|tt9q|ur25|wvk6)|pixel[\\d ]*a?( pro)?( xl)?( fold)?( \\(5g\\))?)( bui|\\))~i',
            ], ['model', ['vendor', 'Google'], ['type', 'mobile']],
            [
                '~(google) (pixelbook( go)?)~i',
            ], ['vendor', 'model'],
            [
                '~droid.+; (a?\\d{3}so|[c-g]\\d{4}|so[-gl]\\w+|xq-\\w\\w\\d\\d)(?= bui|\\).+chrome\\/(?![1-6]{0,1}\\d\\.))~i',
            ], ['model', ['vendor', 'Sony'], ['type', 'mobile']],
            [
                '~sony tablet [ps]~i',
                '~\\b(?:sony)?sgp\\w+(?: bui|\\))~i',
            ], [['model', 'Xperia Tablet'], ['vendor', 'Sony'], ['type', 'tablet']],
            [
                '~(alexa)webm~i',
                '~(kf[a-z]{2}wi|aeo(?!bc)\\w\\w)( bui|\\))~i',
                '~(kf[a-z]+)( bui|\\)).+silk\\/~i',
            ], ['model', ['vendor', 'Amazon'], ['type', 'tablet']],
            [
                '~((?:sd|kf)[0349hijorstuw]+)( bui|\\)).+silk\\/~i',
            ], [['model', '~(.+)~', 'Fire Phone $1'], ['vendor', 'Amazon'], ['type', 'mobile']],
            [
                '~(playbook);[-\\w\\),; ]+(rim)~i',
            ], ['model', 'vendor', ['type', 'tablet']],
            [
                '~\\b((?:bb[a-f]|st[hv])100-\\d)~i',
                '~(?:blackberry|\\(bb10;) (\\w+)~i',
            ], ['model', ['vendor', 'BlackBerry'], ['type', 'mobile']],
            [
                '~(?:\\b|asus_)(transfo[prime ]{4,10} \\w+|eeepc|slider \\w+|nexus 7|padfone|p00[cj])~i',
            ], ['model', ['vendor', 'ASUS'], ['type', 'tablet']],
            [
                '~ (z[bes]6[027][012][km][ls]|zenfone \\d\\w?)\\b~i',
            ], ['model', ['vendor', 'ASUS'], ['type', 'mobile']],
            [
                '~(nexus 9)~i',
            ], ['model', ['vendor', 'HTC'], ['type', 'tablet']],
            [
                '~(htc)[-;_ ]{1,2}([\\w ]+(?=\\)| bui)|\\w+)~i',
                '~(zte)[- ]([\\w ]+?)(?: bui|\\/|\\))~i',
                '~(alcatel|geeksphone|nexian|panasonic(?!(?:;|\\.))|sony(?!-bra))[-_ ]?([-\\w]*)~i',
            ], ['vendor', ['model', '~_~', ' '], ['type', 'mobile']],
            [
                '~tcl (xess p17aa)~i',
                '~droid [\\w\\.]+; ((?:8[14]9[16]|9(?:0(?:48|60|8[01])|1(?:3[27]|66)|2(?:6[69]|9[56])|466))[gqswx])(_\\w(\\w|\\w\\w))?(\\)| bui)~i',
            ], ['model', ['vendor', 'TCL'], ['type', 'tablet']],
            [
                '~droid [\\w\\.]+; (418(?:7d|8v)|5087z|5102l|61(?:02[dh]|25[adfh]|27[ai]|56[dh]|59k|65[ah])|a509dl|t(?:43(?:0w|1[adepqu])|50(?:6d|7[adju])|6(?:09dl|10k|12b|71[efho]|76[hjk])|7(?:66[ahju]|67[hw]|7[045][bh]|71[hk]|73o|76[ho]|79w|81[hks]?|82h|90[bhsy]|99b)|810[hs]))(_\\w(\\w|\\w\\w))?(\\)| bui)~i',
            ], ['model', ['vendor', 'TCL'], ['type', 'mobile']],
            [
                '~(itel) ((\\w+))~i',
            ], [['vendor', Transform::Lower], 'model', ['type', Transform::Map, ['tablet' => ['p10001l', 'w7001'], '*' => 'mobile']]],
            [
                '~droid.+; ([ab][1-7]-?[0178a]\\d\\d?)( bui|\\))~i',
            ], ['model', ['vendor', 'Acer'], ['type', 'tablet']],
            [
                '~droid.+; (m[1-5] note) bui~i',
                '~\\bmz-([-\\w]{2,})~i',
            ], ['model', ['vendor', 'Meizu'], ['type', 'mobile']],
            [
                '~; ((?:power )?armor(?:[\\w ]{0,8}))(?: bui|\\))~i',
            ], ['model', ['vendor', 'Ulefone'], ['type', 'mobile']],
            [
                '~; (energy ?\\w+)(?: bui|\\))~i',
                '~; energizer ([\\w ]+)(?: bui|\\))~i',
            ], ['model', ['vendor', 'Energizer'], ['type', 'mobile']],
            [
                '~; cat (b35);~i',
                '~; (b15q?|s22 flip|s48c|s62 pro)(?: bui|\\))~i',
            ], ['model', ['vendor', 'Cat'], ['type', 'mobile']],
            [
                '~((?:new )?andromax[-\\w ]+)(?: bui|\\))~i',
            ], ['model', ['vendor', 'Smartfren'], ['type', 'mobile']],
            [
                '~droid.+; (a(in)?(0(15|59|6[35])|142)p?)~i',
            ], ['model', ['vendor', 'Nothing'], ['type', 'mobile']],
            [
                '~; (x67 5g|tikeasy \\w+|ac[1789]\\d\\w+)( b|\\))~i',
                '~archos ?(5|gamepad2?|([\\w ]*[t1789]|hello) ?\\d[\\w ]*)( b|\\))~i',
            ], ['model', ['vendor', 'Archos'], ['type', 'tablet']],
            [
                '~archos ([\\w ]+)( b|\\))~i',
                '~; (ac[3-6]\\d\\w{2,8})( b|\\))~i',
            ], ['model', ['vendor', 'Archos'], ['type', 'mobile']],
            [
                '~blackview ([-\\w ]+)( b|\\))~i',
                '~; (a200 pro|bv\\d{4}[-\\w ]*)( b|\\))~i',
            ], ['model', ['vendor', 'Blackview'], ['type', 'mobile']],
            [
                '~; (n159v)~i',
            ], ['model', ['vendor', 'HMD'], ['type', 'mobile']],
            [
                '~((revvl[ \\w\\+]+|tm(?:rv|af)\\w*[45]g(?:tb)?))( b|\\))~i',
            ], ['model', ['type', Transform::Test, ['test' => '~ta?b~i', 'ifTrue' => 'tablet', 'ifFalse' => 'mobile']], ['vendor', 'T-Mobile']],
            [
                '~(imo) (tab \\w+)~i',
                '~(infinix|tecno) (x1101b?|p904|dp(7c|8d|10a)( pro)?|p70[1-3]a?|p904|t1101)~i',
            ], ['vendor', 'model', ['type', 'tablet']],
            [
                '~(blackberry|benq|palm(?=\\-)|sonyericsson|acer|asus(?! zenw)|dell|jolla|meizu|motorola|polytron|tecno|micromax|advan)[-_ ]?([-\\w]*)~i',
                '~; (blu|coolpad|cubot|hmd|imo|infinix|lava|oneplus|tcl|wiko)[_ ]([-\\w\\+ ]+?)(?: bui|\\)|; r)~i',
                '~(hp) ([\\w ]+\\w)~i',
                '~(microsoft); (lumia[\\w ]+)~i',
                '~(oppo) ?([\\w ]+) bui~i',
                '~(hisense) ([ehv][\\w ]+)\\)~i',
                '~droid[^;]+; (philips)[_ ]([sv-x][\\d]{3,4}[xz]?)~i',
            ], ['vendor', 'model', ['type', 'mobile']],
            [
                '~(kobo)\\s(ereader|touch)~i',
                '~(hp).+(touchpad(?!.+tablet)|tablet)~i',
                '~(kindle)\\/([\\w\\.]+)~i',
            ], ['vendor', 'model', ['type', 'tablet']],
            [
                '~(surface duo)~i',
            ], ['model', ['vendor', 'Microsoft'], ['type', 'tablet']],
            [
                '~droid [\\d\\.]+; (fp\\du?)(?: b|\\))~i',
            ], ['model', ['vendor', 'Fairphone'], ['type', 'mobile']],
            [
                '~((?:tegranote|shield t(?!.+d tv))[-\\w ]*?)(?: b|\\))~i',
            ], ['model', ['vendor', 'Nvidia'], ['type', 'tablet']],
            [
                '~(sprint) (\\w+)~i',
            ], ['vendor', 'model', ['type', 'mobile']],
            [
                '~(kin\\.[onetw]{3})~i',
            ], [['model', '~\\.~', ' '], ['vendor', 'Microsoft'], ['type', 'mobile']],
            [
                '~droid.+; ([c6]+|et5[16]|mc[239][23]x?|vc8[03]x?)\\)~i',
            ], ['model', ['vendor', 'Zebra'], ['type', 'tablet']],
            [
                '~droid.+; (ec30|ps20|tc[2-8]\\d[kx])\\)~i',
            ], ['model', ['vendor', 'Zebra'], ['type', 'mobile']],
            [
                '~(philips)[\\w ]+tv~i',
                '~smart-tv.+(samsung)~i',
            ], ['vendor', ['type', 'smarttv']],
            [
                '~hbbtv.+maple;(\\d+)~i',
            ], [['model', '~^~', 'SmartTV'], ['vendor', 'Samsung'], ['type', 'smarttv']],
            [
                '~(vizio)(?: |.+model\\/)(\\w+-\\w+)~i',
                '~tcast.+(lg)e?. ([-\\w]+)~i',
            ], ['vendor', 'model', ['type', 'smarttv']],
            [
                '~(nux; netcast.+smarttv|lg (netcast\\.tv-201\\d|android tv))~i',
            ], [['vendor', 'LG'], ['type', 'smarttv']],
            [
                '~(apple) ?tv~i',
            ], ['vendor', ['model', 'Apple TV'], ['type', 'smarttv']],
            [
                '~crkey.*devicetype\\/chromecast~i',
            ], [['model', 'Chromecast Third Generation'], ['vendor', 'Google'], ['type', 'smarttv']],
            [
                '~crkey.*devicetype\\/([^/]*)~i',
            ], [['model', '~^~', 'Chromecast '], ['vendor', 'Google'], ['type', 'smarttv']],
            [
                '~fuchsia.*crkey~i',
            ], [['model', 'Chromecast Nest Hub'], ['vendor', 'Google'], ['type', 'smarttv']],
            [
                '~crkey~i',
            ], [['model', 'Chromecast'], ['vendor', 'Google'], ['type', 'smarttv']],
            [
                '~(portaltv)~i',
            ], ['model', ['vendor', 'Facebook'], ['type', 'smarttv']],
            [
                '~droid.+aft(\\w+)( bui|\\))~i',
            ], ['model', ['vendor', 'Amazon'], ['type', 'smarttv']],
            [
                '~(shield \\w+ tv)~i',
            ], ['model', ['vendor', 'Nvidia'], ['type', 'smarttv']],
            [
                '~\\(dtv[\\);].+(aquos)~i',
                '~(aquos-tv[\\w ]+)\\)~i',
            ], ['model', ['vendor', 'Sharp'], ['type', 'smarttv']],
            [
                '~(bravia[\\w ]+)( bui|\\))~i',
            ], ['model', ['vendor', 'Sony'], ['type', 'smarttv']],
            [
                '~(mi(tv|box)-?\\w+) bui~i',
            ], ['model', ['vendor', 'Xiaomi'], ['type', 'smarttv']],
            [
                '~Hbbtv.*(technisat) (.*);~i',
            ], ['vendor', 'model', ['type', 'smarttv']],
            [
                '~\\b(roku)[\\dx]*[\\)\\/]((?:dvp-)?[\\d\\.]*)~i',
                '~hbbtv\\/\\d+\\.\\d+\\.\\d+ +\\([\\w\\+ ]*; *([\\w\\d][^;]*);([^;]*)~i',
            ], [['vendor', '~.+\\/(\\w+)~', '$1', Transform::Map, ['LG' => 'lge']], ['model', Transform::Trim], ['type', 'smarttv']],
            [
                '~(playstation \\w+)~i',
            ], ['model', ['vendor', 'Sony'], ['type', 'console']],
            [
                '~\\b(xbox(?: one)?(?!; xbox))[\\); ]~i',
            ], ['model', ['vendor', 'Microsoft'], ['type', 'console']],
            [
                '~(steam ?deck)~i',
            ], [['model', '~\\BD~', ' D'], ['vendor', 'Valve'], ['type', 'console']],
            [
                '~(ouya)~i',
                '~(nintendo) (\\w+)~i',
                '~(retroid) (pocket ([^\\)]+))~i',
                '~droid.+; ((shield|rgcube|gr0006))( bui|\\))~i',
            ], [['vendor', Transform::Map, ['Nvidia' => 'Shield', 'Anbernic' => 'RGCUBE', 'Logitech' => 'GR0006']], 'model', ['type', 'console']],
            [
                '~\\b(sm-[lr]\\d\\d[0156][fnuw]?s?|gear live)\\b~i',
            ], ['model', ['vendor', 'Samsung'], ['type', 'wearable']],
            [
                '~((pebble))app~i',
                '~(asus|google|lg|oppo|xiaomi) ((pixel |zen)?watch[\\w ]*)( bui|\\))~i',
            ], ['vendor', 'model', ['type', 'wearable']],
            [
                '~(ow(?:19|20)?we?[1-3]{1,3})~i',
            ], ['model', ['vendor', 'OPPO'], ['type', 'wearable']],
            [
                '~(watch)(?: ?os[,\\/]|\\d,\\d\\/)[\\d\\.]+~i',
            ], ['model', ['vendor', 'Apple'], ['type', 'wearable']],
            [
                '~(opwwe\\d{3})~i',
            ], ['model', ['vendor', 'OnePlus'], ['type', 'wearable']],
            [
                '~(moto 360)~i',
            ], ['model', ['vendor', 'Motorola'], ['type', 'wearable']],
            [
                '~(smartwatch 3)~i',
            ], ['model', ['vendor', 'Sony'], ['type', 'wearable']],
            [
                '~(g watch r)~i',
            ], ['model', ['vendor', 'LG'], ['type', 'wearable']],
            [
                '~droid.+; (wt63?0{2,3})\\)~i',
            ], ['model', ['vendor', 'Zebra'], ['type', 'wearable']],
            [
                '~droid.+; (glass) \\d~i',
            ], ['model', ['vendor', 'Google'], ['type', 'xr']],
            [
                '~(pico) ([\\w ]+) os\\d~i',
            ], ['vendor', 'model', ['type', 'xr']],
            [
                '~(quest( \\d| pro)?s?).+vr~i',
            ], ['model', ['vendor', 'Facebook'], ['type', 'xr']],
            [
                '~mobile vr; rv.+firefox~i',
            ], [['type', 'xr']],
            [
                '~(tesla)(?: qtcarbrowser|\\/[-\\w\\.]+)~i',
            ], ['vendor', ['type', 'embedded']],
            [
                '~(aeobc)\\b~i',
            ], ['model', ['vendor', 'Amazon'], ['type', 'embedded']],
            [
                '~(homepod).+mac os~i',
            ], ['model', ['vendor', 'Apple'], ['type', 'embedded']],
            [
                '~windows iot~i',
            ], [['type', 'embedded']],
            [
                '~droid.+; ([-\\w ]+) (4k|android|smart|google)[- ]?tv~i',
            ], ['model', ['type', 'smarttv']],
            [
                '~\\b((4k|android|smart|opera)[- ]?tv|tv; rv:|large screen[\\w ]+safari)\\b~i',
            ], [['type', 'smarttv']],
            [
                '~droid .+?; ([^;]+?)(?: bui|; wv\\)|\\) applew|; hmsc).+?(mobile|vr|\\d) safari~i',
            ], ['model', ['type', Transform::Map, ['mobile' => 'Mobile', 'xr' => 'VR', '*' => 'tablet']]],
            [
                '~\\b((tablet|tab)[;\\/]|focus\\/\\d(?!.+mobile))~i',
            ], [['type', 'tablet']],
            [
                '~(phone|mobile(?:[;\\/]| [ \\w\\/\\.]*safari)|pda(?=.+windows ce))~i',
            ], [['type', 'mobile']],
            [
                '~droid .+?; ([\\w\\. -]+)( bui|\\))~i',
            ], ['model', ['vendor', 'Generic']],
        ],
        'engine' => [
            [
                '~windows.+ edge\\/([\\w\\.]+)~i',
            ], ['version', ['name', 'EdgeHTML']],
            [
                '~(arkweb)\\/([\\w\\.]+)~i',
            ], ['name', 'version'],
            [
                '~(lightpanda)\\/([\\w\\.]+)~i',
            ], ['name', 'version'],
            [
                '~webkit\\/537\\.36.+chrome\\/(?!27)([\\w\\.]+)~i',
            ], ['version', ['name', 'Blink']],
            [
                '~(presto)\\/([\\w\\.]+)~i',
                '~(webkit|trident|netfront|netsurf|amaya|lynx|w3m|goanna|servo)\\/([\\w\\.]+)~i',
                '~ekioh(flow)\\/([\\w\\.]+)~i',
                '~(khtml|tasman|links|dillo)[\\/ ]\\(?([\\w\\.]+)~i',
                '~(icab)[\\/ ]([23]\\.[\\d\\.]+)~i',
                '~\\b(libweb)~i',
            ], ['name', 'version'],
            [
                '~ladybird\\/~i',
            ], [['name', 'LibWeb']],
            [
                '~rv\\:([\\w\\.]{1,9})\\b.+(gecko)~i',
            ], ['version', 'name'],
        ],
        'os' => [
            [
                '~(windows nt) (6\\.[23]); arm~i',
            ], [['name', '~N~', 'R'], ['version', Transform::Map, ['7' => '6.1', '8' => '6.2', '10' => ['6.4', '10.0'], '2000' => ['5.0', '5.01'], 'ME' => '4.90', 'NT 3.51' => '3.51', 'NT 4.0' => '4.0', 'XP' => ['5.1', '5.2'], 'Vista' => '6.0', '8.1' => '6.3', 'NT' => '']]],
            [
                '~(windows (?:phone|mobile|iot))(?: os)?[\\/ ]?([\\d\\.]*( se)?)~i',
                '~(windows)[\\/ ](1[01]|2000|3\\.1|7|8(\\.1)?|9[58]|me|server 20\\d\\d( r2)?|vista|xp)~i',
            ], ['name', 'version'],
            [
                '~windows nt ?([\\d\\.\\)]*)(?!.+xbox)~i',
                '~\\bwin(?=3| ?9|n)(?:nt| 9x )?([\\d\\.;]*)~i',
            ], [['version', '~(;|\\))~', '', Transform::Map, ['7' => '6.1', '8' => '6.2', '10' => ['6.4', '10.0'], '2000' => ['5.0', '5.01'], 'ME' => '4.90', 'NT 3.51' => '3.51', 'NT 4.0' => '4.0', 'XP' => ['5.1', '5.2'], 'Vista' => '6.0', '8.1' => '6.3', 'NT' => '']], ['name', 'Windows']],
            [
                '~(windows ce)\\/?([\\d\\.]*)~i',
            ], ['name', 'version'],
            [
                '~[adehimnop]{4,7}\\b(?:.*os ([\\w]+) like mac|; opera)~i',
                '~(?:ios;fbsv|ios(?=.+ip(?:ad|hone)|.+apple ?tv)|ip(?:ad|hone)(?: |.+i(?:pad)?)os|apple ?tv.+ios)[\\/ ]([\\w\\.]+)~i',
                '~\\btvos ?([\\w\\.]+)~i',
                '~cfnetwork\\/.+darwin~i',
            ], [['version', '~_~', '.'], ['name', 'iOS']],
            [
                '~(mac os x) ?([\\w\\. ]*)~i',
                '~(macintosh|mac_powerpc\\b)(?!.+(haiku|morphos))~i',
            ], [['name', 'macOS'], ['version', '~_~', '.']],
            [
                '~android ([\\d\\.]+).*crkey~i',
            ], ['version', ['name', 'Chromecast Android']],
            [
                '~fuchsia.*crkey\\/([\\d\\.]+)~i',
            ], ['version', ['name', 'Chromecast Fuchsia']],
            [
                '~crkey\\/([\\d\\.]+).*devicetype\\/smartspeaker~i',
            ], ['version', ['name', 'Chromecast SmartSpeaker']],
            [
                '~linux.*crkey\\/([\\d\\.]+)~i',
            ], ['version', ['name', 'Chromecast Linux']],
            [
                '~crkey\\/([\\d\\.]+)~i',
            ], ['version', ['name', 'Chromecast']],
            [
                '~droid ([\\w\\.]+)\\b.+(android[- ]x86)~i',
            ], ['version', 'name'],
            [
                '~(ubuntu) ([\\w\\.]+) like android~i',
            ], [['name', '~(.+)~', '$1 Touch'], 'version'],
            [
                '~(harmonyos)[\\/ ]?([\\d\\.]*)~i',
                '~(android|bada|blackberry|kaios|maemo|meego|openharmony|qnx|rim tablet os|sailfish|series40|symbian|tizen)\\w*[-\\/\\.; ]?([\\d\\.]*)~i',
            ], ['name', 'version'],
            [
                '~\\(bb(10);~i',
            ], ['version', ['name', 'BlackBerry']],
            [
                '~(?:symbian ?os|symbos|s60(?=;)|series ?60)[-\\/ ]?([\\w\\.]*)~i',
            ], ['version', ['name', 'Symbian']],
            [
                '~mozilla\\/[\\d\\.]+ \\((?:mobile[;\\w ]*|tablet|tv|[^\\)]*(?:viera|lg(?:l25|-d300)|alcatel ?o.+|y300-f1)); rv:([\\w\\.]+)\\).+gecko\\/~i',
            ], ['version', ['name', 'Firefox OS']],
            [
                '~\\b(?:hp)?wos(?:browser)?\\/([\\w\\.]+)~i',
                '~webos(?:[ \\/]?|\\.tv-20(?=2[2-9]))(\\d[\\d\\.]*)~i',
            ], ['version', ['name', 'webOS']],
            [
                '~web0s;.+?(?:chr[o0]me|safari)\\/(\\d+)~i',
            ], [['version', Transform::Map, ['1' => '537', '2' => '538', '3' => '38', '4' => '53', '5' => '68', '6' => '79', '22' => '87', '23' => '94', '24' => '108', '25' => '120', '*' => 'TV']], ['name', 'webOS']],
            [
                '~watch(?: ?os[,\\/ ]|\\d,\\d\\/)([\\d\\.]+)~i',
            ], ['version', ['name', 'watchOS']],
            [
                '~cros [\\w]+(?:\\)| ([\\w\\.]+)\\b)~i',
            ], ['version', ['name', 'Chrome OS']],
            [
                '~kepler ([\\w\\.]+); (aft|aeo)~i',
            ], ['version', ['name', 'Vega OS']],
            [
                '~(netrange)mmh~i',
                '~(nettv)\\/(\\d+\\.[\\w\\.]+)~i',
            ], ['name', 'version'],
            [
                '~steam ?deck~i',
            ], [['name', 'SteamOS']],
            [
                '~(nintendo|playstation) (\\w+)~i',
                '~(xbox); +xbox ([^\\);]+)~i',
                '~(pico) .+os([\\w\\.]+)~i',
                '~\\b(joli|palm)\\b ?(?:os)?\\/?([\\w\\.]*)~i',
                '~linux.+(mint)[\\/\\(\\) ]?([\\w\\.]*)~i',
                '~(mageia|vectorlinux|fuchsia|arcaos|arch(?= ?linux))[;l ]([\\d\\.]*)~i',
                '~([kxln]?ubuntu|debian|suse|opensuse|gentoo|slackware|fedora|mandriva|centos|pclinuxos|red ?hat|zenwalk|linpus|raspbian|plan 9|minix|risc os|contiki|deepin|manjaro|elementary os|sabayon|linspire|knoppix)(?: gnu[\\/ ]linux)?(?: enterprise)?(?:[- ]linux)?(?:-gnu)?[-\\/ ]?(?!chrom|package)([-\\w\\.]*)~i',
                '~((?:open)?solaris)[-\\/ ]?([\\w\\.]*)~i',
                '~\\b(aix)[; ]([1-9\\.]{0,4})~i',
                '~(hurd|linux|morphos)(?: (?:arm|x86|ppc)\\w*| ?)([\\w\\.]*)~i',
                '~(gnu) ?([\\w\\.]*)~i',
                '~\\b([-frentopcghs]{0,5}bsd|dragonfly)[\\/ ]?(?!amd|[ix346]{1,2}86)([\\w\\.]*)~i',
                '~(haiku) ?(r\\d)?~i',
            ], ['name', 'version'],
            [
                '~(sunos) ?([\\d\\.]*)~i',
            ], [['name', 'Solaris'], 'version'],
            [
                '~\\b(beos|os\\/2|amigaos|openvms|hp-ux|serenityos)~i',
                '~(unix) ?([\\w\\.]*)~i',
            ], ['name', 'version'],
        ],
    ];
    public const EXTENSIONS = [
        'CLIs' => [
            'browser' => [
                [
                    '~(wget|curl|lynx|elinks|httpie|powershell)[\\/ ]\\(?([\\w\\.-]+)~i',
                ], ['name', 'version', ['type', 'cli']],
            ],
        ],
        'Crawlers' => [
            'browser' => [
                [
                    '~((?:adidx|ahrefs|amazon|(?:amzn|oai)-search|awario(?:smart|rss)?|bing|borderx|brave|cc|contx|coveo|criteo|dot|duckduck(?:go-favicons-)?|exa|facebook|gpt|iask|kagi|kangaroo |kimi(?:-search)?|linkedin|mj12|mojeek|onespot-scraper|perplexity|qualified|sbintuitions|semrush|seznam|surdotly|swift|yep)bot)\\/([\\w\\.-]+)~i',
                    '~(algolia crawler(?: renderscript)?)\\/?([\\w\\.]*)~i',
                    '~(applebot(?:-extended)?)\\/?([\\w\\.]*)~i',
                    '~(baiduspider[-imagevdonwsfcpr]{0,7})\\/?([\\w\\.]*)~i',
                    '~(claude(?:bot|-searchbot|-web)|anthropic-ai)\\/?([\\w\\.]*)~i',
                    '~(coccocbot-(?:image|web))\\/([\\w\\.]+)~i',
                    '~(daum(?:oa)?(?:-image)?|hubspot crawler)[ \\/]([\\w\\.]+)~i',
                    '~(facebook(?:externalhit|catalog)|meta-(?:externalagent|externalads|webindexer))\\/([\\w\\.]+)~i',
                    '~(google(?:bot|other|-inspectiontool)(?:-image|-video|-news)?|storebot-google)\\/?([\\w\\.]*)~i',
                    '~(ia_archiver|archive\\.org_bot)\\/?([\\w\\.]*)~i',
                    '~(oncrawl) mobile\\/([\\w\\.]+)~i',
                    '~(qwantbot(?:-news)?)[-\\w]*\\/?([\\w\\.]*)~i',
                    '~((?:semrush|splitsignal)bot[-abcfimostw]*)\\/?([\\w\\.-]*)~i',
                    '~(sogou (?:pic|head|web|orion|news) spider)\\/([\\w\\.]+)~i',
                    '~(y!?j-(?:asr|br[uw]|dscv|mmp|vsidx|wsc))\\/([\\w\\.]+)~i',
                    '~(yandex(?:(?:mobile)?(?:accessibility|additional|com|renderresources|screenshot|sprav)?bot(?!.+mirror)|image(?:s|resizer)|adnet|blogs|favicons|market|media|metrika|news|ontodb(?:api)?|partner|rca|tracker|turbo|verti(?:cal)?s|webmaster|video(?:parser)?))\\/([\\w\\.]+)~i',
                    '~(yeti)\\/([\\w\\.]+)~i',
                    '~((?:aihit|blex|diff|fish|huggingface-|liner|msn|pangu|replicate-|runpod-|timpi|together-|xai-|you|zum)bot|(?:audisto |brightedge |magpie-|velenpublicweb)crawler|(?:chatglm-|line|screaming frog seo |yisou)spider|cloudflare(?:-autorag|b\\w{21}r)|cotoyogi|(?:firecrawl|twin)agent|freespoke|omgili(?:bot)?|openai image downloader|startpagep\\w{14}xy|webzio-extended)\\/?([\\w\\.]*)~i',
                ], ['name', 'version', ['type', 'crawler']],
                [
                    '~(ev-crawler)\\/([\\w\\.]+)~i',
                ], [['name', 'Headline'], 'version', ['type', 'crawler']],
                [
                    '~(yandexbot\\/([\\w\\.]+); mirrordetector)~i',
                ], [['name', '~\\/.+;~i', ''], 'version', ['type', 'crawler']],
                [
                    '~((?:adsbot|apis|mediapartners)-google(?:-mobile)?|google-?(?:other|cloudvertexbot|extended|notebooklm|safety))~i',
                    '~\\b((ai2|aspiegel|atlassian-|dataforseo|deepseek|imagesift|petal|seekport|turnitin|v0|yacy)bot|360spider-?(image|video)?|baidu-ads|botify|(byte|tiktok)spider|cohere-training-data-crawler|elastic(?=\\/s)|marginalia|proximic|siteimprove(?=bot|\\.com)|teoma|webzio|yahoo! slurp)~i',
                ], ['name', ['type', 'crawler']],
            ],
        ],
        'ExtraDevices' => [
            'device' => [
                [
                    '~(nook)[\\w ]+build\\/(\\w+)~i',
                    '~(dell) (strea[kpr\\d ]*[\\dko])~i',
                    '~(le[- ]+pan)[- ]+(\\w{1,9}) bui~i',
                    '~(trinity)[- ]*(t\\d{3}) bui~i',
                    '~(gigaset)[- ]+(q\\w{1,9}) bui~i',
                    '~(vodafone) ([\\w ]+)(?:\\)| bui)~i',
                ], ['vendor', 'model', ['type', 'tablet']],
                [
                    '~(u304aa)~i',
                ], ['model', ['vendor', 'AT&T'], ['type', 'mobile']],
                [
                    '~\\bsie-(\\w*)~i',
                ], ['model', ['vendor', 'Siemens'], ['type', 'mobile']],
                [
                    '~\\b(rct\\w+) b~i',
                ], ['model', ['vendor', 'RCA'], ['type', 'tablet']],
                [
                    '~\\b(venue[\\d ]{2,7}) b~i',
                ], ['model', ['vendor', 'Dell'], ['type', 'tablet']],
                [
                    '~\\b(q(?:mv|ta)\\w+) b~i',
                ], ['model', ['vendor', 'Verizon'], ['type', 'tablet']],
                [
                    '~\\b(?:barnes[& ]+noble |bn[rt])([\\w\\+ ]*) b~i',
                ], ['model', ['vendor', 'Barnes & Noble'], ['type', 'tablet']],
                [
                    '~\\b(tm\\d{3}\\w+) b~i',
                ], ['model', ['vendor', 'NuVision'], ['type', 'tablet']],
                [
                    '~\\b(k88) b~i',
                ], ['model', ['vendor', 'ZTE'], ['type', 'tablet']],
                [
                    '~\\b(nx\\d{3}j) b~i',
                ], ['model', ['vendor', 'ZTE'], ['type', 'mobile']],
                [
                    '~\\b(gen\\d{3}) b.+49h~i',
                ], ['model', ['vendor', 'Swiss'], ['type', 'mobile']],
                [
                    '~\\b(zur\\d{3}) b~i',
                ], ['model', ['vendor', 'Swiss'], ['type', 'tablet']],
                [
                    '~^((zeki)?tb.*\\b) b~i',
                ], ['model', ['vendor', 'Zeki'], ['type', 'tablet']],
                [
                    '~\\b([yr]\\d{2}) b~i',
                    '~\\b(?:dragon[- ]+touch |dt)(\\w{5}) b~i',
                ], ['model', ['vendor', 'Dragon Touch'], ['type', 'tablet']],
                [
                    '~\\b(ns-?\\w{0,9}) b~i',
                ], ['model', ['vendor', 'Insignia'], ['type', 'tablet']],
                [
                    '~\\b((nxa|next)-?\\w{0,9}) b~i',
                ], ['model', ['vendor', 'NextBook'], ['type', 'tablet']],
                [
                    '~\\b(xtreme\\_)?(v(1[045]|2[015]|[3469]0|7[05])) b~i',
                ], [['vendor', 'Voice'], 'model', ['type', 'mobile']],
                [
                    '~\\b(lvtel\\-)?(v1[12]) b~i',
                ], [['vendor', 'LvTel'], 'model', ['type', 'mobile']],
                [
                    '~\\b(ph-1) ~i',
                ], ['model', ['vendor', 'Essential'], ['type', 'mobile']],
                [
                    '~\\b(v(100md|700na|7011|917g).*\\b) b~i',
                ], ['model', ['vendor', 'Envizen'], ['type', 'tablet']],
                [
                    '~\\b(trio[-\\w\\. ]+) b~i',
                ], ['model', ['vendor', 'MachSpeed'], ['type', 'tablet']],
                [
                    '~\\btu_(1491) b~i',
                ], ['model', ['vendor', 'Rotor'], ['type', 'tablet']],
            ],
        ],
        'Emails' => [
            'browser' => [
                [
                    '~(android)\\/([\\w\\.-]+email)~i',
                ], ['name', 'version', ['type', 'email']],
                [
                    '~((?:air|aqua|blue|claws|daum|fair|fox|k-9|mac|nylas|pegasus|poco|poly|proton|samsung|squirrel|yahoo) ?e?mail(?:-desktop| app| bridge)?|microsoft outlook|r2mail2|spicebird|turnpike|yahoomobile|(?:microsoft )?outlook(?:-express)?|macoutlook|windows-live-mail|alpine|balsa|barca|canary|emclient|eudora|evolution|geary|gnus|horde::imp|incredimail|kmail2?|kontact|lotus-notes|mail(?:bird|mate|spring)|mutt|navermailapp|newton|nine|postbox|rainloop|roundcube webmail|spar(?:row|kdesktop)|sylpheed|the bat!|thunderbird|trojita|tutanota-desktop|wanderlust|zdesktop|zohomail-desktop)(?:m.+ail; |[\\/ ])([\\w\\.-]+)~i',
                ], [['name', Transform::Email], 'version', ['type', 'email']],
                [
                    '~(mail)\\/([\\w\\.]+) cf~i',
                ], ['name', 'version', ['type', 'email']],
                [
                    '~(zimbra)\\/([\\w\\.-]+)~i',
                ], ['name', 'version', ['type', 'email']],
            ],
        ],
        'Fetchers' => [
            'browser' => [
                [
                    '~(asana|ahrefssiteaudit|(?:bing|microsoft)preview|blueno|(?:amzn|chatgpt|claude|kimi|mistralai|perplexity)-user|cohere-ai|flipboardproxy|hubspot page fetcher|mastodon|(?:bitly|bufferlinkpreview|discord|duckassist|linkedin|pinterest|reddit|roger|siteaudit|twitter|uptime(?:ro)?|ward|zoom)bot|google-site-verification|iframely|kakaotalk-scrap|meta-externalfetcher|y!?j-dlc|yandex(?:calendar|direct(?:dyn)?|fordomain|pagechecker|searchshop)|yadirectfetcher|whatsapp)\\/([\\w\\.]+)~i',
                    '~(bluesky) cardyb\\/([\\w\\.]+)~i',
                    '~(feedly)(?:bot)?\\/([\\w\\.]+)~i',
                    '~agent-(novaact)\\/([\\w\\.]+)~i',
                    '~(skypeuripreview) preview\\/([\\w\\.]+)~i',
                    '~(slack(?:bot)?(?:-imgproxy|-linkexpanding)?) ([\\w\\.]+)~i',
                ], ['name', 'version', ['type', 'fetcher']],
                [
                    '~((?:better uptime |keybase|telegram|vercel)bot|lighthouse$|feedfetcher-google|gemini-deep-research|google(?:docs|imageproxy|-read-aloud|-pagerenderer|producer)|snap url preview|vercel(flags|tracing|-(favicon|screenshot)-bot)|virustotal(?=cloud)|yandex(?:sitelinks|userproxy))~i',
                ], ['name', ['type', 'fetcher']],
            ],
            'os' => [
                [
                    '~whatsapp\\/[\\d\\.]+ (a|i)~i',
                ], [['name', Transform::WhatsApp]],
            ],
        ],
        'InApps' => [
            'browser' => [
                [
                    '~\\bcodex\\/([\\w\\.]+).+electron\\/~i',
                ], ['version', ['name', 'ChatGPT'], ['type', 'inapp']],
                [
                    '~\\b(discord|figma|mattermost|notion|postman|rambox|rocket.chat|slack|teams)\\/([\\w\\.]+).+(electron\\/|; ios)~i',
                    '~(flipboard)\\/([\\w\\.]+)~i',
                ], ['name', 'version', ['type', 'inapp']],
                [
                    '~(evernote) win~i',
                    '~(teams)mobile-(ios|and)~i',
                ], ['name', ['type', 'inapp']],
                [
                    '~chatlyio\\/([\\d\\.]+)~i',
                ], ['version', ['name', 'Slack'], ['type', 'inapp']],
                [
                    '~ultralite app_version\\/([\\w\\.]+)~i',
                ], ['version', ['name', 'TikTok Lite'], ['type', 'inapp']],
                [
                    '~\\) code\\/([\\d\\.]+).+electron\\/~i',
                ], ['version', ['name', 'VS Code'], ['type', 'inapp']],
                [
                    '~jp\\.co\\.yahoo\\.(?:android\\.yjtop|ipn\\.appli)\\/([\\d\\.]+)~i',
                ], ['version', ['name', 'Yahoo! Japan'], ['type', 'inapp']],
            ],
        ],
        'Libraries' => [
            'browser' => [
                [
                    '~^((?:apache|go|java)-http-?client|axios|bun|dart|deno|got|(?:guzzle|lua-resty-|ocaml-co|ok)http|hackney|http\\.rb|java|jetty|libwww-perl|needle|node(?:\\.js|-fetch|-superagent)|php-soap|postmanruntime|python-(?:httpx|urllib[23]?|requests)|rest-client|scrapy)\\/([\\w\\.]+)~i',
                    '~(adobeair|aiohttp|jsdom)\\/([\\w\\.]+)~i',
                    '~(nutch)-([\\w\\.-]+)(\\(|$)~i',
                    '~\\((java)\\/([\\w\\.]+)~i',
                ], ['name', 'version', ['type', 'library']],
                [
                    '~(node-fetch|phpcrawl|undici)~i',
                ], ['name', ['type', 'library']],
            ],
        ],
        'MediaPlayers' => [
            'browser' => [
                [
                    '~(apple(?:coremedia|tv))\\/([\\w\\._]+)~i',
                    '~(coremedia) v([\\w\\._]+)~i',
                    '~(ares|clementine|music player daemon|nexplayer|ossproxy) ([\\w\\.-]+)~i',
                    '~^(aqualung|audacious|audimusicstream|amarok|bass|bsplayer|core|gnomemplayer|gvfs|irapp|lyssna|music on console|nero (?:home|scout)|nokia\\d+|nsplayer|psp-internetradioplayer|quicktime|rma|radioapp|radioclientapplication|soundtap|stagefright|streamium|totem|videos|xbmc|xine|xmms)\\/([\\w\\.-]+)~i',
                    '~(lg player|nexplayer) ([\\d\\.]+)~i',
                    '~player\\/(nexplayer|lg player) ([\\w\\.-]+)~i',
                    '~(gstreamer) souphttpsrc.+libsoup\\/([\\w\\.-]+)~i',
                    '~(htc streaming player) [\\w_]+ \\/ ([\\d\\.]+)~i',
                    '~(lavf)([\\d\\.]+)~i',
                    '~(mplayer)(?: |\\/)(?:(?:sherpya-){0,1}svn)(?:-| )(r\\d+(?:-\\d+[\\w\\.-]+))~i',
                    '~ (songbird)\\/([\\w\\.-]+)~i',
                    '~(winamp)(?:3 version|mpeg| ) ([\\w\\.-]+)~i',
                    '~(vlc)(?:\\/| media player - version )([\\w\\.-]+)~i',
                    '~^(foobar2000|itunes|smp)\\/([\\d\\.]+)~i',
                    '~com\\.(riseupradioalarm)\\/([\\d\\.]*)~i',
                    '~(mplayer)(?:\\s|\\/| unknown-)([\\w\\.\\-]+)~i',
                    '~(windows)\\/([\\w\\.-]+) upnp\\/[\\d\\.]+ dlnadoc\\/[\\d\\.]+ home media server~i',
                ], ['name', 'version', ['type', 'mediaplayer']],
                [
                    '~(flrp)\\/([\\w\\.-]+)~i',
                ], [['name', 'Flip Player'], 'version', ['type', 'mediaplayer']],
                [
                    '~(fstream|media player classic|inlight radio|mplayer|nativehost|nero showtime|ocms-bot|queryseekspider|tapinradio|tunein radio|winamp|yourmuze)~i',
                ], ['name', ['type', 'mediaplayer']],
                [
                    '~(htc_one_s|windows-media-player|wmplayer)\\/([\\w\\.-]+)~i',
                ], [['name', '~[_-]~', ' '], 'version', ['type', 'mediaplayer']],
                [
                    '~(rad.io|radio.(?:de|at|fr)) ([\\d\\.]+)~i',
                ], [['name', 'rad.io'], 'version', ['type', 'mediaplayer']],
            ],
        ],
        'Vehicles' => [
            'device' => [
                [
                    '~aftlbt962e2~i',
                ], [['vendor', 'BMW']],
                [
                    '~dilink.+(byd) auto~i',
                ], ['vendor'],
                [
                    '~aftlft962x3~i',
                ], [['vendor', 'Jeep'], ['model', 'Wagooner']],
                [
                    '~(rivian) (r1t)~i',
                ], ['vendor', 'model'],
                [
                    '~vcc.+netfront~i',
                ], [['vendor', 'Volvo']],
            ],
        ],
    ];
}
