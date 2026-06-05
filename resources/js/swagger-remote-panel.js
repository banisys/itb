import SwaggerUI from 'swagger-ui'
//import 'swagger-ui/dist/swagger-ui.css';

var siteUrl = document.head.querySelector('meta[name="base"]') ? document.head.querySelector('meta[name="base"]').content : '';
SwaggerUI({
    dom_id: '#swagger-api',
    url: siteUrl + 'swagger/remote-panel-api.yaml',
});