@block @block_oksigeniaaravo
Feature: Open and close the provider's access door
  In order to know when my provider is in my site
  As a manager of a hosting client
  I need to open the access door, to see it open and to close it

  Background:
    Given the following "users" exist:
      | username   | firstname | lastname | email                |
      | provdaniel | Daniel    | Ferrer   | daniel@example.com   |
      | gestion    | Marta     | Vidal    | marta@example.com    |
    And the following "system role assigns" exist:
      | user    | course               | role    |
      | gestion | Acceptance test site | manager |
    And the following config values are set as admin:
      | dooraccounts | provdaniel | block_oksigeniaaravo |

  Scenario: The door is opened, and closed by whoever opened it
    Given I log in as "gestion"
    And I go to the visits through the access door
    And I should see "The door is closed"
    When I set the field "Something I asked for" to "requested"
    And I set the field "Write down what, if you like" to "Install a plugin"
    And I click on "button[name='hours'][value='1']" "css_element"
    Then I should see "The door is open"
    And I should see "There is no record yet of anybody coming in"
    And I press "Close the door now"
    And I should see "You have just closed it"
    And I should see "Install a plugin"
    And I should see "Seal no. 1"

  Scenario: The provider's account comes in only while the door is open, and it cannot operate it
    Given the access door is open for "1" hours
    When I log in as "provdaniel"
    And I log out
    And I log in as "gestion"
    And I go to the visits through the access door
    Then I should see "Daniel Ferrer"
    And I press "Close the door now"
    And I log out
    # Straight to the login page: on 5.3 the site home of a visitor already is the login page, with no link to follow.
    And I visit "/login/index.php"
    And I set the field "Username" to "provdaniel"
    And I set the field "Password" to "provdaniel"
    And I press "Log in"
    # The login error, whatever its words: «Invalid login» up to 5.0, «Unable to log in» on 5.3.
    Then "#loginerrormessage" "css_element" should exist
    And "Log out" "link" should not exist

  @javascript @accessibility
  Scenario: The page of the visits is accessible with the door closed and open
    Given I log in as "gestion"
    And I go to the visits through the access door
    And the page should meet accessibility standards
    When I click on "Open the door" "text"
    And I click on "Something I asked for" "radio"
    And I click on "button[name='hours'][value='1']" "css_element"
    Then I should see "The door is open"
    And the page should meet accessibility standards

  @javascript @accessibility
  Scenario: An entry to the server is told on the card and on the page of the visits
    Given the following config values are set as admin:
      | serverentries | 1 | block_oksigeniaaravo |
    And "provdaniel" has come into the server for "Check last night's backup"
    When I log in as "gestion"
    And I go to the visits through the access door
    Then I should see "The door is closed"
    And I should see "Daniel Ferrer has been in the server since"
    And I should see "Our entries to its server are written down here too"
    And the page should meet accessibility standards
    And "provdaniel" has left the server
    And I reload the page
    And I should not see "has been in the server since"
    And I should see "Left the server"
    And I should see "Check last night's backup"
    And I should see "Seal no. 1"
    And the page should meet accessibility standards
