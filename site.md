# Sites
The sites are hosted at Azehosting which uses WHM/cPanel.
Each site has it's own WHM account with a package/plan.
The codebase for each site is on it's own Github repo on an Github organization account.
A workflow action is setup on each repo to build and deploy the files to the WHM account.
It should still be possible to create and manage sites on WHM. This would ideally be the single source of truth.

## Creating a new site
When creating a new site, you would either create a brand new site or link to an existing account/site already created on WHM.

### 1. New Site
These are the potential fields for when creating a new site
#### 1. Domain Name
#### 2. Site Type. Show as a select field. Values: (WordPress, Bedrock + Sage, WP Orion)
#### 3. Customer. Show as a select field.
#### 4. PHP Version
#### 5. DB Name (auto-suggested from domain)
#### 6. Plan

### 2. Existing Site
These are the potential fields for when creating an existing site
#### 1. GitHub Repo. Show as a select field.
#### 2. WHM Site. Show as a select field

## Site
When view each site on the dashboard there should be a bunch of different stuff to view and manage.

## Data
1. Domain name
2. Customer (link to Customer model)
3. Color

### Potential submenu - some might be grouped
1. Overview
2. Deployments
3. Logs
4. Maintenance
5. Observer/Monitoring
6. Plugins
7. Domains
8. Cache
9. Migration
10. Search Replace
11. Settings
12. WP Options
13. Env
14. Server
