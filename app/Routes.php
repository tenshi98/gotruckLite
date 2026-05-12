<?php
/* =========================================
   Registro de Endpoints de la API
   ========================================= */

// Autenticación
addRoute('GET',  '/',           'modules/users/controllers/AuthController', 'showLogin',  ['rate_limit']);
addRoute('GET',  '/login',      'modules/users/controllers/AuthController', 'showLogin',  ['rate_limit']);
addRoute('POST', '/api/login',  'modules/users/controllers/AuthController', 'login',      ['rate_limit']);
addRoute('POST', '/api/logout', 'modules/users/controllers/AuthController', 'logout',     ['auth']);

// Principal
addRoute('GET',    '/principal',        'modules/main/controllers/principalController', 'main',   ['auth']);

// Principal
addRoute('GET', '/maquetas/botones',     'modules/main/controllers/maquetaController', 'botones',       ['auth']);
addRoute('GET', '/maquetas/cards',       'modules/main/controllers/maquetaController', 'cards',         ['auth']);
addRoute('GET', '/maquetas/formularios', 'modules/main/controllers/maquetaController', 'formularios',   ['auth']);
addRoute('GET', '/maquetas/graficos',    'modules/main/controllers/maquetaController', 'graficos',      ['auth']);
addRoute('GET', '/maquetas/iconos',      'modules/main/controllers/maquetaController', 'iconos',        ['auth']);
addRoute('GET', '/maquetas/tablas',      'modules/main/controllers/maquetaController', 'tablas',        ['auth']);
addRoute('GET', '/maquetas/tipografia',  'modules/main/controllers/maquetaController', 'tipografia',    ['auth']);



// CRUD Items
addRoute('GET',    '/api/items',        'modules/items/controllers/ItemController', 'list',   ['auth']);
addRoute('POST',   '/api/items/search', 'modules/items/controllers/ItemController', 'list',   ['auth']);
addRoute('GET',    '/api/items/{id}',   'modules/items/controllers/ItemController', 'show',   ['auth']);
addRoute('POST',   '/api/items',        'modules/items/controllers/ItemController', 'create', ['auth']);
addRoute('PUT',    '/api/items/{id}',   'modules/items/controllers/ItemController', 'update', ['auth']);
addRoute('DELETE', '/api/items/{id}',   'modules/items/controllers/ItemController', 'delete', ['auth']);



