@theme @theme_boosted
Feature: Boosted theme settings
  In order to customise the Boosted theme
  As an admin
  I need to use its settings page

  Background:
    Given I log in as "admin"
    And I navigate to "Appearance > Themes" in site administration
    And I click on "Edit theme settings 'Boosted'" "link"

  @javascript
  Scenario: Admin sees every settings tab and can switch between them
    Then I should see "General" in the "#region-main .nav-tabs" "css_element"
    And I should see "Colours" in the "#region-main .nav-tabs" "css_element"
    And I should see "Fonts" in the "#region-main .nav-tabs" "css_element"
    And I should see "Header" in the "#region-main .nav-tabs" "css_element"
    And I should see "Footer" in the "#region-main .nav-tabs" "css_element"
    And I should see "Login Page" in the "#region-main .nav-tabs" "css_element"
    And I should see "Front Page" in the "#region-main .nav-tabs" "css_element"
    And I should see "Advanced" in the "#region-main .nav-tabs" "css_element"
    And I should see "Styles" in the "#region-main .nav-tabs" "css_element"
    And I should see "About" in the "#region-main .nav-tabs" "css_element"
    And I click on "Front Page" "link" in the "#region-main .nav-tabs" "css_element"
    And "#theme_boosted_frontpage.active" "css_element" should exist

  Scenario: Only the presets shipped with the theme are offered
    Then the "Theme style" select box should contain "default.scss"
    And the "Theme style" select box should contain "plain.scss"
    And the "Theme style" select box should not contain "dark.scss"

  Scenario: Admin can change a setting
    When I set the field "s_theme_boosted_brandcolor" to "#1c70cf"
    And I press "Save changes"
    Then I should see "Changes saved"
    And the field "s_theme_boosted_brandcolor" matches value "#1c70cf"

  @javascript
  Scenario: The settings of the blocks follow the number of blocks without saving
    Given I click on "Footer" "link" in the "#region-main .nav-tabs" "css_element"
    And "#admin-footerblocktitle4" "css_element" should be visible
    When I set the field "s_theme_boosted_footerlayout" to "1"
    Then "#admin-footerblocktitle1" "css_element" should be visible
    And "#admin-footerblockcontent1" "css_element" should be visible
    And "#admin-footerblocktitle2" "css_element" should not be visible
    And "#admin-footerblockcontent2" "css_element" should not be visible
    And I click on "Front Page" "link" in the "#region-main .nav-tabs" "css_element"
    And "#admin-infoblockcontent1" "css_element" should not be visible
    And I set the field "s_theme_boosted_infoblockslayout" to "2"
    And "#admin-infoblockcontent2" "css_element" should be visible
    And "#admin-infoblockcontent3" "css_element" should not be visible
