/**
 * Full API base URL so profile/login/register always hit the correct server.
 * Use: apiUrl("getProfile.php") => "http://localhost/user-authentication/back-end/api/getProfile.php"
 */
var API_BASE = (function () {
  var path = window.location.pathname || '';
  var match = path.match(/^(.*)\/front-end\//);
  if (match) return window.location.origin + match[1];
  return '';
})();

function apiUrl(endpoint) {
  if (API_BASE) return API_BASE + '/back-end/api/' + endpoint;
  return '../../back-end/api/' + endpoint;
}
