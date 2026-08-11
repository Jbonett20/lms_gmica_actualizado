<?php
/**
 * Proxy local para cursos SCORM exportados con Next.js.
 * Permite aplicar compatibilidad SCORM sin modificar archivos extraidos.
 */
session_start();

if (!isset($_SESSION['idUsuario'])) {
    http_response_code(401);
    exit('No autorizado');
}

function resolve_scorm_file($relative_path) {
    $project_root = realpath(__DIR__ . '/..');
    $candidate = realpath(__DIR__ . '/' . $relative_path);

    if (!$project_root || !$candidate || strpos($candidate, $project_root) !== 0 || !is_file($candidate)) {
        return false;
    }

    return $candidate;
}

function patch_next_scorm_bundle($js) {
    $replacements = [
        [
            '(0,a.useEffect)(()=>{try{n.getSuspendData().then(e=>{if(e.currentLessonId){let t=j(e.currentLessonId);i(t),m(e.currentLessonId)}e.finishedLessons&&h(e.finishedLessons.split(",")||[])}),n.completionStatus&&"completed"!==x&&v(n.completionStatus)}catch(e){console.error("Unable to getSuspendData",e)}},[null==n?void 0:n.learnerName]);let N=',
            '(0,a.useEffect)(()=>{if(!(null==n?void 0:n.apiConnected))return;try{n.getSuspendData().then(e=>{if(e.currentLessonId){let t=j(e.currentLessonId);i(t),m(e.currentLessonId)}e.finishedLessons&&h(e.finishedLessons.split(",")||[])}),n.completionStatus&&"completed"!==x&&v(n.completionStatus)}catch(e){console.error("Unable to getSuspendData",e)}},[null==n?void 0:n.learnerName,null==n?void 0:n.apiConnected]);let N='
        ],
        [
            '(0,a.useEffect)(()=>{y()},[null==n?void 0:n.learnerName]);let b=',
            '(0,a.useEffect)(()=>{(null==n?void 0:n.apiConnected)&&y()},[null==n?void 0:n.learnerName,null==n?void 0:n.apiConnected]);let b='
        ],
        [
            'M&&P&&("number"==typeof(null==Z?void 0:Z.performance)&&Z.performance>=((null==eN?void 0:eN.approvalPercentage)||0)||!C)',
            'M&&P&&!C'
        ],
        [
            'k&&S&&("number"==typeof(null==f?void 0:f.performance)&&f.performance>=100||!m)',
            'k&&S&&!m'
        ]
    ];

    foreach ($replacements as $replacement) {
        $js = str_replace($replacement[0], $replacement[1], $js);
    }

    return $js;
}

function get_empty_evaluation_notice_script() {
    return <<<'HTML'
<script>
(function () {
    if (window.__AUTOTRAIN_EMPTY_EVALUATION_NOTICE__) {
        return;
    }

    window.__AUTOTRAIN_EMPTY_EVALUATION_NOTICE__ = true;
    window.__AUTOTRAIN_EMPTY_EVALUATIONS__ = [];

    function hasItems(value) {
        return Array.isArray(value) && value.length > 0;
    }

    function hasEvaluationQuestions(lesson) {
        return hasItems(lesson && lesson.data && lesson.data.questions) ||
            hasItems(lesson && lesson.cards) ||
            hasItems(lesson && lesson.schema && lesson.schema.children) ||
            hasItems(lesson && lesson.schema && lesson.schema.root && lesson.schema.root.children);
    }

    function detectEmptyEvaluations(course) {
        if (!course || !Array.isArray(course.lessons)) {
            return [];
        }

        return course.lessons.filter(function (lesson) {
            return lesson && lesson.type === "evaluation" && !hasEvaluationQuestions(lesson);
        }).map(function (lesson) {
            return {
                id: lesson.id || "",
                name: lesson.name || "Evaluacion"
            };
        });
    }

    function getNoticeText() {
        var evaluations = window.__AUTOTRAIN_EMPTY_EVALUATIONS__ || [];
        var name = evaluations[0] && evaluations[0].name ? evaluations[0].name : "esta evaluacion";

        return "No se puede iniciar " + name + " porque no tiene preguntas configuradas. Contacta al administrador para corregir el contenido del curso.";
    }

    function createNotice() {
        var notice = document.createElement("div");
        notice.setAttribute("data-autotrain-empty-evaluation-notice", "true");
        notice.style.cssText = [
            "max-width:620px",
            "margin:16px auto",
            "padding:14px 18px",
            "border-radius:12px",
            "border:1px solid #f59e0b",
            "background:#fffbeb",
            "color:#7c2d12",
            "font-family:Arial,sans-serif",
            "font-size:14px",
            "line-height:1.45",
            "box-shadow:0 8px 24px rgba(0,0,0,.08)",
            "text-align:center"
        ].join(";");
        notice.textContent = getNoticeText();

        return notice;
    }

    function applyNotice() {
        if (!window.__AUTOTRAIN_EMPTY_EVALUATIONS__ || !window.__AUTOTRAIN_EMPTY_EVALUATIONS__.length) {
            return;
        }

        var buttons = Array.prototype.slice.call(document.querySelectorAll("button"));
        buttons.forEach(function (button) {
            var text = (button.textContent || "").trim().toUpperCase();

            if (text.indexOf("INICIAR EVALUACI") === -1) {
                return;
            }

            button.disabled = true;
            button.setAttribute("aria-disabled", "true");
            button.style.opacity = "0.55";
            button.style.cursor = "not-allowed";
            button.title = getNoticeText();

            var container = button.parentElement && button.parentElement.parentElement ?
                button.parentElement.parentElement :
                button.parentElement;

            if (!container || container.querySelector("[data-autotrain-empty-evaluation-notice]")) {
                return;
            }

            container.insertBefore(createNotice(), container.firstChild);
        });
    }

    function scheduleNotice() {
        window.setTimeout(applyNotice, 50);
        window.setTimeout(applyNotice, 400);
        window.setTimeout(applyNotice, 1200);
    }

    var originalFetch = window.fetch;
    if (typeof originalFetch === "function") {
        window.fetch = function () {
            var fetchArguments = arguments;
            var requestedUrl = String(fetchArguments[0] && fetchArguments[0].url ? fetchArguments[0].url : fetchArguments[0] || "");

            return originalFetch.apply(this, fetchArguments).then(function (response) {
                if (!/course\.json(?:\?|$)/.test(requestedUrl)) {
                    return response;
                }

                return response.clone().json().then(function (course) {
                    window.__AUTOTRAIN_EMPTY_EVALUATIONS__ = detectEmptyEvaluations(course);

                    if (window.__AUTOTRAIN_EMPTY_EVALUATIONS__.length) {
                        console.warn("[SCORM] Evaluacion sin preguntas detectada", window.__AUTOTRAIN_EMPTY_EVALUATIONS__);
                        scheduleNotice();
                    }

                    return new Response(JSON.stringify(course), {
                        status: response.status,
                        statusText: response.statusText,
                        headers: {
                            "Content-Type": "application/json; charset=UTF-8",
                            "Cache-Control": "no-store"
                        }
                    });
                }).catch(function () {
                    return response;
                });
            });
        };
    }

    if (document.readyState === "loading") {
        document.addEventListener("DOMContentLoaded", scheduleNotice);
    } else {
        scheduleNotice();
    }

    new MutationObserver(applyNotice).observe(document.documentElement, {
        childList: true,
        subtree: true
    });
})();
</script>
HTML;
}

$url = isset($_GET['url']) ? $_GET['url'] : '';
$asset = isset($_GET['asset']) ? $_GET['asset'] : '';

if ($url === '') {
    http_response_code(400);
    exit('Falta URL');
}

$html_file = resolve_scorm_file($url);

if (!$html_file || strtolower(pathinfo($html_file, PATHINFO_EXTENSION)) !== 'html') {
    http_response_code(404);
    exit('Curso no encontrado');
}

$html_dir = dirname($html_file);

if ($asset !== '') {
    $asset_file = realpath($html_dir . '/' . $asset);

    if (!$asset_file || strpos($asset_file, $html_dir) !== 0 || !is_file($asset_file) || strtolower(pathinfo($asset_file, PATHINFO_EXTENSION)) !== 'js') {
        http_response_code(404);
        exit('Asset no encontrado');
    }

    header('Content-Type: application/javascript; charset=UTF-8');
    header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
    echo patch_next_scorm_bundle(file_get_contents($asset_file));
    exit;
}

$html = file_get_contents($html_file);
$base_href = htmlspecialchars(dirname($url) . '/', ENT_QUOTES, 'UTF-8');
$proxy_path = isset($_SERVER['SCRIPT_NAME']) ? $_SERVER['SCRIPT_NAME'] : 'scorm_next_proxy.php';
$app_base = rtrim(dirname(dirname($proxy_path)), '/');
$favicon_href = ($app_base === '' ? '' : $app_base) . '/template/login/images/faviconAutotrain.png';

if (stripos($html, '<base ') === false) {
    $html = preg_replace('/<head([^>]*)>/i', '<head$1><base href="' . $base_href . '">', $html, 1);
}

if (stripos($html, '__AUTOTRAIN_EMPTY_EVALUATION_NOTICE__') === false) {
    $html = preg_replace('/<head([^>]*)>/i', '<head$1>' . get_empty_evaluation_notice_script(), $html, 1);
}

if (stripos($html, 'rel="icon"') === false && stripos($html, "rel='icon'") === false) {
    $html = preg_replace(
        '/<head([^>]*)>/i',
        '<head$1><link rel="icon" type="image/png" href="' . htmlspecialchars($favicon_href, ENT_QUOTES, 'UTF-8') . '">',
        $html,
        1
    );
}

$html = preg_replace_callback(
    '/<script([^>]+)src=["\']([^"\']*_next\/static\/chunks\/pages\/index-[^"\']+\.js)["\']([^>]*)><\/script>/i',
    function ($matches) use ($proxy_path, $url) {
        $asset_src = $matches[2];
        $proxy_src = $proxy_path . '?url=' . rawurlencode($url) . '&asset=' . rawurlencode($asset_src) . '&v=' . filemtime(__FILE__);

        return '<script' . $matches[1] . 'src="' . htmlspecialchars($proxy_src, ENT_QUOTES, 'UTF-8') . '"' . $matches[3] . '></script>';
    },
    $html,
    1
);

header('Content-Type: text/html; charset=UTF-8');
header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
echo $html;
