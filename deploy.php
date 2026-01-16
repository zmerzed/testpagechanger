<?php
namespace Deployer;

require 'recipe/laravel.php';

// Project name
set('application', 'pcci');
set('application-prod', 'pcci');

// Project repository
set('repository', 'git@gitlab.potentpages.com:potentpages/page-change-checker-interface.git');

// [Optional] Allocate tty for git clone. Default value is false.
set('git_tty', false); 

// Shared files/dirs between deploys 
set('shared_files', [
    '.env'
]);
add('shared_dirs', [
    'storage'
]);

// Writable dirs by web server 
add('writable_dirs', []);

set('allow_anonymous_stats', false);

set('symlink_deploy_path', '{{deploy_path}}');
set('symlink_origin_path', '{{deploy_path}}/current');


// Hosts
// Production (Docker)
host('Production Docker')
    ->hostname('docker-01.potentpages.com')
    ->user('root')
    ->port(22)
    ->forwardAgent(true)
    ->addSshOption('UserKnownHostsFile', '/dev/null')
    ->addSshOption('StrictHostKeyChecking', 'no')
    ->stage('production_docker')
    ->roles('app')
    ->set('http_user', 'tdeploy')
    ->set('root_folder', '/mnt/site-data/pcci.test.potentpages.com')
    ->set('apps_path', '{{root_folder}}/app')
    ->set('webroot_path', '{{apps_path}}/public')
    ->set('ciapps_path', '{{apps_path}}/CI_APPS')
    ->set('deploy_path', '{{ciapps_path}}/{{application-prod}}')
    ->set('branch', 'master')
    ->set('symlink_target_path', '{{webroot_path}}')
    ->set('relative_link_path', 'CI_APPS/{{application-prod}}/current')
    ->set('symlink_target_path', 'public');

// Develop (Docker)
/*host('Develop Docker')
    ->hostname('docker-01.potentpages.com')
    ->user('root')
    ->port(22)
    ->forwardAgent(true)
    ->addSshOption('UserKnownHostsFile', '/dev/null')
    ->addSshOption('StrictHostKeyChecking', 'no')
    ->stage('develop_docker')
    ->roles('app')
    ->set('http_user', 'tdeploy')
    ->set('root_folder', '/mnt/site-data/fni.dev.potentpages.com')
    ->set('apps_path', '{{root_folder}}/app')
    ->set('webroot_path', '{{apps_path}}/public')
    ->set('ciapps_path', '{{apps_path}}/CI_APPS')
    ->set('deploy_path', '{{ciapps_path}}/{{application-prod}}')
    ->set('branch', 'develop')
    ->set('symlink_target_path', '{{webroot_path}}')
    ->set('relative_link_path', 'CI_APPS/{{application-prod}}/current')
    ->set('symlink_target_path', 'public');
*/

// Tasks
task('link', function () {
    //run("ln -sf {{symlink_origin_path}} {{symlink_target_path}}");
    //run("rm -Rf {{symlink_target_path}}/.env");
    //run("ln -sf {{symlink_deploy_path}}/shared/.env {{symlink_target_path}}/.env");
    //run("cd {{apps_path}} && ln -sf {{relative_link_path}} {{symlink_target_path}}");
    run("cd {{deploy_path}}/current/build && ln -s .vite/manifest.json manifest.json");
    run("cd {{deploy_path}}/current/public && ln -s ../build build");
});

desc('Deploy your project');
task('deploy', [
    'deploy:info',
    'deploy:prepare',
    'deploy:lock',
    'deploy:release',
    'deploy:update_code',
    'deploy:shared',
    'deploy:vendors',
    'deploy:writable',
    'artisan:storage:link',
    'artisan:queue:restart',
//    'artisan:view:cache',
//    'artisan:config:cache',
//    'artisan:optimize',
    'deploy:symlink',
    'deploy:unlock',
    'cleanup',
]);

// [Optional] if deploy fails automatically unlock.
after('deploy:failed', 'deploy:unlock');
