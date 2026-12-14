# Create the GitHub Project board "Team Product Backlog" and populate it
# from the issues/labels created by scripts/setup-backlog.py.
#
# PREREQUISITE (interactive, must be run by you - browser device flow):
#   gh auth refresh -s project -s read:project --hostname github.com
# Then:
#   .\scripts\setup-project.ps1
#
# Idempotent-ish: re-running reuses the existing project/fields if found,
# and simply re-adds/re-sets issue items. Status options (5 columns) cannot
# be fully set via `gh project field-create` (Status is a default field);
# finish that one step in the UI - see docs/BOARD_SETUP.md §1.

$ErrorActionPreference = "Continue"
$Owner = "ABK-00"
$Repo  = "ABK-00/agile_methodology"
$Title = "Team Product Backlog"

Write-Host "== Checking project scope =="
gh project list --owner $Owner 2>&1 | Out-Null
if ($LASTEXITCODE -ne 0) {
    Write-Host "Missing 'project' scope. Run first (interactive):"
    Write-Host "  gh auth refresh -s project -s read:project --hostname github.com"
    exit 1
}

Write-Host "== Find or create project '$Title' =="
$listJson = gh project list --owner $Owner --format json 2>$null | ConvertFrom-Json
$project = $listJson.projects | Where-Object { $_.title -eq $Title } | Select-Object -First 1
if (-not $project) {
    $created = gh project create --owner $Owner --title $Title --format json | ConvertFrom-Json
    $number = $created.number
    Write-Host "Created project #$number : $($created.url)"
} else {
    $number = $project.number
    Write-Host "Using existing project #$number : $($project.url)"
}

Write-Host "== Link project to repository =="
gh project link $number --owner $Owner --repo $Repo 2>&1 | Out-Null

Write-Host "== Fields: Priority (P0-P3), Story Points (number), Sprint =="
$fields = gh project field-list $number --owner $Owner --format json 2>$null | ConvertFrom-Json
$fieldNames = @()
if ($fields.fields) { $fieldNames = $fields.fields | ForEach-Object { $_.name } }

if ($fieldNames -notcontains "Priority") {
    gh project field-create $number --owner $Owner --name "Priority" `
        --data-type SINGLE_SELECT --single-select-options "P0,P1,P2,P3"
}
if ($fieldNames -notcontains "Story Points") {
    gh project field-create $number --owner $Owner --name "Story Points" --data-type NUMBER
}
if ($fieldNames -notcontains "Sprint") {
    gh project field-create $number --owner $Owner --name "Sprint" `
        --data-type SINGLE_SELECT --single-select-options "Sprint 1,Sprint 2,Sprint 3,Sprint 4,Backlog"
}
Write-Host "Fields now:"; gh project field-list $number --owner $Owner

Write-Host "== Add all open issues; set Priority / Story Points / Sprint from labels =="
$issuesJson = gh issue list --repo $Repo --state open --limit 200 --format json 2>$null | ConvertFrom-Json
foreach ($issue in $issuesJson) {
    $url = $issue.url
    gh project item-add $number --owner $Owner --url $url 2>$null | Out-Null

    $labelNames = $issue.labels | ForEach-Object { $_.name }
    $pri = $labelNames | Where-Object { $_ -like "priority:*" } | Select-Object -First 1
    if ($pri) {
        $val = ($pri -split ":")[1]
        gh project item-edit $number --owner $Owner --url $url --field "Priority" --value $val 2>$null | Out-Null
    }
    $est = $labelNames | Where-Object { $_ -like "estimate:*" } | Select-Object -First 1
    if ($est) {
        $pts = [double](($est -split ":")[1])
        gh project item-edit $number --owner $Owner --url $url --field "Story Points" --number $pts 2>$null | Out-Null
    }
    $sprint = $issue.milestone.title
    if ($sprint -like "Sprint 1*") { $sval = "Sprint 1" }
    elseif ($sprint -like "Sprint 2*") { $sval = "Sprint 2" }
    elseif ($sprint -like "Sprint 3*") { $sval = "Sprint 3" }
    elseif ($sprint -like "Sprint 4*") { $sval = "Sprint 4" }
    else { $sval = "Backlog" }
    gh project item-edit $number --owner $Owner --url $url --field "Sprint" --value $sval 2>$null | Out-Null
    Write-Host "  $($issue.number): $($issue.title) -> Priority/Points/Sprint set"
}

Write-Host ""
Write-Host "DONE. Finish in the UI (docs/BOARD_SETUP.md §1):"
Write-Host " 1. Status field -> options: Product Backlog, Ready, In Progress, Review / Testing, Done"
Write-Host " 2. Board view grouped by Status; set WIP limits: In Progress = 2, Review / Testing = 2"
Write-Host " 3. Workflows: issue closed -> Done; PR opened -> Review / Testing"
Write-Host "Project: https://github.com/orgs/$Owner/projects/$number  (or https://github.com/users/$Owner/projects/$number)"
