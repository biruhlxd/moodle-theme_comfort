@theme @theme_comfort
Feature: Block regions of the Comfort theme
  In order to make the Dashboard welcoming
  As a site administrator
  I can place blocks in the hero and top regions

  Background:
    Given the following config values are set as admin:
      | theme | comfort |
    And the following "users" exist:
      | username | firstname | lastname |
      | student1 | Sam       | Learner  |
    And the following "blocks" exist:
      | blockname         | contextlevel | reference | pagetypepattern | defaultregion |
      | calendar_upcoming | System       | 1         | my-index        | comfort-hero  |
      | online_users      | System       | 1         | my-index        | comfort-top   |

  Scenario: Blocks show in the regions they were placed in
    When I log in as "student1"
    Then I should see "Upcoming events" in the ".comfort-region--comfort-hero" "css_element"
    And I should see "Online users" in the ".comfort-region--comfort-top" "css_element"
    And ".comfort-region--comfort-bottom" "css_element" should not exist

  Scenario: Regions have readable names for screen readers
    When I log in as "student1"
    Then "section.comfort-region[aria-label='Hero']" "css_element" should exist
    And "section.comfort-region[aria-label='Top']" "css_element" should exist

  @javascript @accessibility
  Scenario: The Dashboard with blocks in the theme's regions meets accessibility standards
    When I log in as "student1"
    Then the page should meet accessibility standards with "wcag143" extra tests
