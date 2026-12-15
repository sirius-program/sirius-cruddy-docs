<?php

declare(strict_types=1);

namespace App;

final class Documentation
{
    public const array GROUPS = [
        'started' => [
            'label'  => 'Getting Started',
            'prefix' => 'getting-started',
            'pages'  => [
                'introduction'   => ['view' => 'docs.started.introduction', 'title' => 'Introduction', 'icon' => 'heroicon-s-rocket-launch'],
                'installation'   => ['view' => 'docs.started.installation', 'title' => 'Installation', 'icon' => 'heroicon-s-clipboard-document-list', 'legacy' => 'installation'],
                'architecture'   => ['view' => 'docs.started.architecture', 'title' => 'Architecture', 'icon' => 'heroicon-s-square-3-stack-3d', 'legacy' => 'architecture'],
                'ai-agent-skill' => ['view' => 'docs.started.ai-agent-skill', 'title' => 'AI Agent Skill', 'icon' => 'heroicon-s-sparkles', 'legacy' => 'ai-skills'],
                'license'        => ['view' => 'docs.started.license', 'title' => 'License', 'icon' => 'heroicon-s-scale'],
                'changelog'      => ['view' => 'docs.started.changelog', 'title' => 'Changelog', 'icon' => 'heroicon-s-clock'],
            ],
        ],
        'preparation' => [
            'label'  => 'Preparation',
            'prefix' => 'preparation',
            'pages'  => [
                'quick-start'         => ['view' => 'docs.preparation.quick-start', 'title' => 'Quick start', 'icon' => 'heroicon-s-bolt', 'legacy' => 'quick-start'],
                'models'              => ['view' => 'docs.preparation.models', 'title' => 'Models and tables', 'icon' => 'heroicon-s-circle-stack', 'legacy' => 'models'],
                'database-inspection' => ['view' => 'docs.preparation.database-inspection', 'title' => 'Database inspection', 'icon' => 'heroicon-s-magnifying-glass', 'legacy' => 'databases'],
            ],
        ],
        'generation' => [
            'label'  => 'Generation',
            'prefix' => 'generation',
            'pages'  => [
                'make-crud'            => ['view' => 'docs.generation.make-crud', 'title' => 'CRUD wizard', 'icon' => 'heroicon-s-command-line', 'legacy' => 'wizard'],
                'fields'               => ['view' => 'docs.generation.fields', 'title' => 'Fields and validation', 'icon' => 'heroicon-s-adjustments-horizontal', 'legacy' => 'fields'],
                'saved-configurations' => ['view' => 'docs.generation.saved-configurations', 'title' => 'Import and export', 'icon' => 'heroicon-s-arrows-right-left'],
                'files-and-routes'     => ['view' => 'docs.generation.files-and-routes', 'title' => 'Files and routes', 'icon' => 'heroicon-s-folder-open', 'legacy' => 'generation'],
            ],
        ],
        'customization' => [
            'label'  => 'Customization',
            'prefix' => 'customization',
            'pages'  => [
                'actions-and-policies' => ['view' => 'docs.customization.actions-and-policies', 'title' => 'Actions and policies', 'icon' => 'heroicon-s-shield-check', 'legacy' => 'actions'],
                'layouts-and-tables'   => ['view' => 'docs.customization.layouts-and-tables', 'title' => 'Layouts and tables', 'icon' => 'heroicon-s-table-cells', 'legacy' => 'layouts'],
                'shared-traits'        => ['view' => 'docs.customization.shared-traits', 'title' => 'Shared traits', 'icon' => 'heroicon-s-puzzle-piece'],
                'stubs'                => ['view' => 'docs.customization.stubs', 'title' => 'Publish stubs', 'icon' => 'heroicon-s-code-bracket', 'legacy' => 'stubs'],
            ],
        ],
        'verification' => [
            'label'  => 'Verification',
            'prefix' => 'verification',
            'pages'  => [
                'testing'         => ['view' => 'docs.verification.testing', 'title' => 'Pest tests', 'icon' => 'heroicon-s-beaker', 'legacy' => 'testing'],
                'deployment'      => ['view' => 'docs.verification.deployment', 'title' => 'Deployment', 'icon' => 'heroicon-s-cloud-arrow-up', 'legacy' => 'release'],
                'troubleshooting' => ['view' => 'docs.verification.troubleshooting', 'title' => 'Troubleshooting', 'icon' => 'heroicon-s-wrench-screwdriver', 'legacy' => 'troubleshooting'],
            ],
        ],
    ];
}
